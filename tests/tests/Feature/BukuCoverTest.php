<?php

use App\Models\Buku;
use App\Models\Genre;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->withoutVite();
    Storage::fake('public');

    $this->genre = Genre::create(['name' => 'Fiksi']);
    $this->actingAs(User::factory()->create());
});

function dataBuku(array $override = []): array
{
    return array_merge([
        'judul' => 'Laskar Pelangi',
        'harga' => 85000,
        'deskripsi' => 'Kisah anak-anak Belitung.',
    ], $override);
}

function fileGambar(string $namaFile): UploadedFile
{
    // Gambar mini asli (1x1 piksel), jadi test tidak membutuhkan ekstensi GD.
    $isiGambar = [
        'png' => 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==',
        'jpg' => '/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAP//////////////////////////////////////////////////////////////////////////////////////wgALCAABAAEBAREA/8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQABPxA=',
        'webp' => 'UklGRhoAAABXRUJQVlA4TA0AAAAvAAAAEAcQERGIiP4HAA==',
    ];

    $ekstensi = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
    $kunci = $ekstensi === 'jpeg' ? 'jpg' : $ekstensi;

    return UploadedFile::fake()->createWithContent($namaFile, base64_decode($isiGambar[$kunci]));
}

function fileGambarBesar(): UploadedFile
{
    // PNG valid yang ukurannya melebihi batas 2 MB (2048 KB).
    $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==');

    return UploadedFile::fake()->createWithContent('besar.png', $png.str_repeat('0', 2049 * 1024));
}

function bukuDenganCover(Genre $genre, string $path = 'buku/cover/lama.png'): Buku
{
    Storage::disk('public')->put($path, 'isi-gambar-lama');

    return Buku::create(dataBuku(['genre_id' => $genre->id, 'gambar_cover' => $path]));
}

test('buku baru tersimpan dengan cover di folder buku/cover pada public storage', function () {
    $response = $this->post(route('buku.store'), dataBuku([
        'genre_id' => $this->genre->id,
        'gambar_cover' => fileGambar('cover.png'),
    ]));

    $response->assertRedirect(route('buku'));

    $buku = Buku::firstOrFail();
    expect($buku->genre_id)->toBe($this->genre->id)
        ->and($buku->gambar_cover)->toStartWith('buku/cover/');
    Storage::disk('public')->assertExists($buku->gambar_cover);
});

test('cover jpg, jpeg, png, dan webp diterima', function (string $namaFile) {
    $this->post(route('buku.store'), dataBuku([
        'genre_id' => $this->genre->id,
        'gambar_cover' => fileGambar($namaFile),
    ]))->assertSessionHasNoErrors();

    expect(Buku::count())->toBe(1);
})->with(['cover.jpg', 'cover.jpeg', 'cover.png', 'cover.webp']);

test('cover wajib diunggah saat menambah buku', function () {
    $this->post(route('buku.store'), dataBuku(['genre_id' => $this->genre->id]))
        ->assertSessionHasErrors('gambar_cover');

    expect(Buku::count())->toBe(0);
});

test('file bertipe tidak didukung ditolak', function () {
    $this->post(route('buku.store'), dataBuku([
        'genre_id' => $this->genre->id,
        'gambar_cover' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
    ]))->assertSessionHasErrors('gambar_cover');

    expect(Buku::count())->toBe(0);
});

test('file lebih dari 2 MB ditolak', function () {
    $this->post(route('buku.store'), dataBuku([
        'genre_id' => $this->genre->id,
        'gambar_cover' => fileGambarBesar(),
    ]))->assertSessionHasErrors(['gambar_cover' => 'Ukuran cover buku maksimal 2 MB.']);

    expect(Buku::count())->toBe(0);
});

test('genre wajib dipilih dan harus ada di tabel genres', function () {
    $cover = fn () => fileGambar('cover.png');

    $this->post(route('buku.store'), dataBuku(['gambar_cover' => $cover()]))
        ->assertSessionHasErrors('genre_id');

    $this->post(route('buku.store'), dataBuku(['genre_id' => 9999, 'gambar_cover' => $cover()]))
        ->assertSessionHasErrors('genre_id');

    expect(Buku::count())->toBe(0);
});

test('form edit menampilkan genre terpilih dan cover tersimpan', function () {
    Genre::create(['name' => 'Sejarah']);
    $buku = bukuDenganCover($this->genre);

    $this->get(route('buku.edit', $buku))
        ->assertOk()
        ->assertSee('multipart/form-data', false)
        ->assertSee('value="'.$this->genre->id.'" selected', false)
        ->assertSee('Cover buku Laskar Pelangi')
        ->assertSee(route('buku.cover.download', $buku), false);
});

test('edit tanpa unggahan baru mempertahankan cover lama', function () {
    $buku = bukuDenganCover($this->genre);

    $this->put(route('buku.update', $buku), dataBuku([
        'judul' => 'Judul Baru',
        'genre_id' => $this->genre->id,
    ]))->assertRedirect(route('buku'));

    $buku->refresh();
    expect($buku->judul)->toBe('Judul Baru')
        ->and($buku->gambar_cover)->toBe('buku/cover/lama.png');
    Storage::disk('public')->assertExists('buku/cover/lama.png');
});

test('mengganti cover memperbarui path dan menghapus file lama', function () {
    $buku = bukuDenganCover($this->genre);

    $this->put(route('buku.update', $buku), dataBuku([
        'genre_id' => $this->genre->id,
        'gambar_cover' => fileGambar('baru.png'),
    ]))->assertRedirect(route('buku'));

    $buku->refresh();
    expect($buku->gambar_cover)->not->toBe('buku/cover/lama.png')
        ->and($buku->gambar_cover)->toStartWith('buku/cover/');
    Storage::disk('public')->assertExists($buku->gambar_cover);
    Storage::disk('public')->assertMissing('buku/cover/lama.png');
});

test('edit dengan cover tidak valid tidak menghapus cover lama', function () {
    $buku = bukuDenganCover($this->genre);

    $this->put(route('buku.update', $buku), dataBuku([
        'genre_id' => $this->genre->id,
        'gambar_cover' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
    ]))->assertSessionHasErrors('gambar_cover');

    Storage::disk('public')->assertExists('buku/cover/lama.png');
});

test('daftar buku menampilkan cover atau tampilan pengganti untuk buku lama', function () {
    $denganCover = bukuDenganCover($this->genre);
    Buku::create(dataBuku(['judul' => 'Buku Lama', 'genre_id' => $this->genre->id]));

    $this->get(route('buku'))
        ->assertOk()
        ->assertSee($denganCover->cover_url, false)
        ->assertSee('Belum ada cover')
        ->assertSee('Buku Lama');
});

test('tombol unduh mengirim cover sebagai attachment dengan nama berdasarkan judul', function () {
    $buku = bukuDenganCover($this->genre);

    $this->get(route('buku.cover.download', $buku))
        ->assertOk()
        ->assertDownload('cover-laskar-pelangi.png');
});

test('unduh cover mengembalikan 404 jika path kosong', function () {
    $buku = Buku::create(dataBuku(['genre_id' => $this->genre->id]));

    $this->get(route('buku.cover.download', $buku))->assertNotFound();
});

test('unduh cover mengembalikan 404 jika file tidak ada di storage', function () {
    $buku = Buku::create(dataBuku([
        'genre_id' => $this->genre->id,
        'gambar_cover' => 'buku/cover/hilang.png',
    ]));

    $this->get(route('buku.cover.download', $buku))->assertNotFound();
});

test('unduh cover mengikuti middleware autentikasi', function () {
    $buku = bukuDenganCover($this->genre);
    auth()->logout();

    $this->get(route('buku.cover.download', $buku))->assertRedirect(route('login'));
});
