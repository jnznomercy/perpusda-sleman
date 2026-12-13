<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fiksi = Genre::firstOrCreate([
            'name' => 'Fiksi',
        ]);
        $nonfiksi = Genre::firstOrCreate([
            'name' => 'Nonfiksi',
        ]);
        $pengembanganDiri = Genre::firstOrCreate([
            'name' => 'Pengembangan Diri',
        ]);
        $umum = Genre::firstOrCreate([
            'name' => 'Umum',
        ]);
        /** @var array<int, array{judul: string, harga: int, deskripsi: string}> $fiksiBukus */
        $fiksiBukus = [

            ['judul' => 'Laskar Pelangi', 'harga' => 95000, 'deskripsi' => 'Sepuluh anak dari Belitung bersekolah di sekolah sederhana dan berjuang meraih mimpi bersama guru-guru yang penuh dedikasi.'],
            ['judul' => 'Bumi Manusia', 'harga' => 125000, 'deskripsi' => 'Minke, pribumi terpelajar di masa kolonial, jatuh cinta pada Annelies dan menghadapi ketidakadilan hukum serta diskriminasi.'],
            ['judul' => 'Sang Alkemis', 'harga' => 69000, 'deskripsi' => 'Santiago, seorang penggembala dari Andalusia, mengikuti mimpinya mencari harta karun di Mesir.'],
            ['judul' => 'Harry Potter dan Batu Bertuah', 'harga' => 150000, 'deskripsi' => 'Harry mengetahui bahwa dirinya penyihir dan memulai pendidikan di Hogwarts, tempat ia menemukan rahasia tentang Batu Bertuah.'],
            ['judul' => 'The Hobbit', 'harga' => 135000, 'deskripsi' => 'Bilbo Baggins bergabung dengan Thorin dan para kurcaci dalam perjalanan untuk merebut kembali Erebor dari naga Smaug.'],
            ['judul' => 'Pride and Prejudice', 'harga' => 89000, 'deskripsi' => 'Elizabeth Bennet dan Mr. Darcy menghadapi prasangka, harga diri, serta tuntutan sosial dalam kisah karya Jane Austen.'],
            ['judul' => 'To Kill a Mockingbird', 'harga' => 129000, 'deskripsi' => 'Scout Finch menyaksikan ayahnya membela Tom Robinson dalam perkara rasial di kota kecil Alabama pada era Depresi.'],

        ];
        $nonfiksiBukus = [

            ['judul' => 'Sapiens: Riwayat Singkat Umat Manusia', 'harga' => 138000, 'deskripsi' => 'Yuval Noah Harari menelusuri perjalanan manusia dari pemburu-pengumpul hingga revolusi pertanian, ilmiah, dan industri.'],
            ['judul' => 'Guns, Germs, and Steel', 'harga' => 145000, 'deskripsi' => 'Jared Diamond menjelaskan bagaimana geografi, tanaman, dan hewan domestik membentuk perbedaan perkembangan peradaban dunia.'],
            ['judul' => 'Sejarah Indonesia Modern 1200-2008', 'harga' => 185000, 'deskripsi' => 'M.C. Ricklefs memaparkan sejarah Indonesia dari masuknya Islam, masa kolonial, kemerdekaan, hingga era reformasi.'],
            ['judul' => 'Sejarah Dunia yang Disembunyikan', 'harga' => 110000, 'deskripsi' => 'Jonathan Black mengulas sisi lain sejarah dunia lewat tradisi esoteris, mitos, dan kepercayaan kuno.'],

        ];
        $pengembanganDiriBukus = [

            ['judul' => 'Filosofi Teras', 'harga' => 98000, 'deskripsi' => 'Henry Manampiring memperkenalkan Stoisisme sebagai pegangan menghadapi emosi negatif dan hidup lebih tenang.'],
            ['judul' => 'Dunia Sophie', 'harga' => 119000, 'deskripsi' => 'Novel Jostein Gaarder tentang Sophie yang belajar sejarah filsafat Barat dari Yunani kuno hingga abad modern.'],
            ['judul' => 'Meditations', 'harga' => 79000, 'deskripsi' => 'Catatan pribadi Kaisar Marcus Aurelius tentang disiplin diri, kebajikan, dan cara menerima hal di luar kendali.'],
            ['judul' => 'The Republic', 'harga' => 95000, 'deskripsi' => 'Plato membahas keadilan, negara ideal, dan peran filsuf dalam memimpin melalui dialog Sokrates.'],

        ];
        $umumBukus = [

            ['judul' => 'A Brief History of Time', 'harga' => 99000, 'deskripsi' => 'Stephen Hawking menjelaskan asal-usul alam semesta, lubang hitam, dan hakikat waktu dengan bahasa yang mudah dipahami.'],
            ['judul' => 'Cosmos', 'harga' => 125000, 'deskripsi' => 'Carl Sagan mengajak pembaca menjelajahi sejarah alam semesta, bintang, dan tempat manusia di dalamnya.'],
            ['judul' => 'The Selfish Gene', 'harga' => 115000, 'deskripsi' => 'Richard Dawkins memandang evolusi dari sudut gen dan memperkenalkan konsep meme.'],
            ['judul' => 'Astrophysics for People in a Hurry', 'harga' => 89000, 'deskripsi' => 'Neil deGrasse Tyson merangkum konsep utama astrofisika, dari Big Bang hingga materi gelap, dalam bab-bab singkat.'],

        ];

        foreach ($fiksiBukus as $buku) {
            $fiksi->bukus()->updateOrCreate(
                ['judul' => $buku['judul']],
                [
                    'harga' => $buku['harga'],
                    'deskripsi' => $buku['deskripsi'],
                ],
            );
        }

        foreach ($nonfiksiBukus as $buku) {
            $nonfiksi->bukus()->updateOrCreate(
                ['judul' => $buku['judul']],
                [
                    'harga' => $buku['harga'],
                    'deskripsi' => $buku['deskripsi'],
                ],
            );
        }



        foreach ($pengembanganDiriBukus as $buku) {
            $pengembanganDiri->bukus()->updateOrCreate(
                ['judul' => $buku['judul']],
                [
                    'harga' => $buku['harga'],
                    'deskripsi' => $buku['deskripsi'],
                ],
            );
        }

        foreach ($umumBukus as $buku) {
            $umum->bukus()->updateOrCreate(
                ['judul' => $buku['judul']],
                [
                    'harga' => $buku['harga'],
                    'deskripsi' => $buku['deskripsi'],
                ],
            );
        }
    }
}
