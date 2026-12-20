<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Genre;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class BukuController extends Controller
{
    private const COVER_DIRECTORY = 'buku/cover';

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'genre_id' => ['nullable', 'integer', 'exists:genres,id'],
            'harga_min' => ['nullable', 'integer', 'min:0'],
            'harga_max' => [
                'nullable',
                'integer',
                'min:0',
                Rule::when(
                    is_numeric($request->input('harga_min')) && is_numeric($request->input('harga_max')),
                    ['gte:harga_min'],
                ),
            ],
        ], [
            'q.max' => 'Kata kunci maksimal 100 karakter.',
            'genre_id.integer' => 'Genre tidak valid.',
            'genre_id.exists' => 'Genre yang dipilih tidak ditemukan.',
            'harga_min.integer' => 'Harga minimum harus berupa bilangan bulat.',
            'harga_min.min' => 'Harga minimum tidak boleh negatif.',
            'harga_max.integer' => 'Harga maksimum harus berupa bilangan bulat.',
            'harga_max.min' => 'Harga maksimum tidak boleh negatif.',
            'harga_max.gte' => 'Harga maksimum tidak boleh lebih kecil dari harga minimum.',
        ]);

        $search = trim($filters['q'] ?? '');
        $genreId = $filters['genre_id'] ?? null;
        $hargaMin = $filters['harga_min'] ?? null;
        $hargaMax = $filters['harga_max'] ?? null;

        $bukuQuery = Buku::query()
            ->with(['genre'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('judul', 'like', '%'.$search.'%')
                        ->orWhere('deskripsi', 'like', '%'.$search.'%');
                });
            })
            ->when($genreId !== null, function (Builder $query) use ($genreId): void {
                $query->where('genre_id', $genreId);
            })
            ->when($hargaMin !== null, function (Builder $query) use ($hargaMin): void {
                $query->where('harga', '>=', $hargaMin);
            })
            ->when($hargaMax !== null, function (Builder $query) use ($hargaMax): void {
                $query->where('harga', '<=', $hargaMax);
            });

        return view('buku.index', [
            'bukuList' => $bukuQuery->latest()->orderByDesc('id')->paginate(9)->withQueryString(),
            'genreList' => Genre::query()->orderBy('name')->get(),
            'filters' => [
                'q' => $search,
                'genre_id' => $genreId,
                'harga_min' => $hargaMin,
                'harga_max' => $hargaMax,
            ],
            'hasFilters' => $search !== '' || $genreId !== null || $hargaMin !== null || $hargaMax !== null,
        ]);
    }

    public function create()
    {
        return view("buku.create", [
            'genreList' => Genre::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(
            $this->rules(coverIsRequired: true),
            $this->messages(),
        );

        $data['gambar_cover'] = $request->file('gambar_cover')->store(self::COVER_DIRECTORY, 'public');

        try {
            Buku::create($data);
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($data['gambar_cover']);

            throw $exception;
        }

        return redirect()->route('buku');
    }

    public function edit(Buku $buku)
    {
        return view("buku.edit", [
            'buku' => $buku,
            'genreList' => Genre::orderBy('name')->get(),
        ]);
    }

    public function show(string $id)
    {
        return 'Detail buku '.$id;
    }

    public function update(Request $request, Buku $buku)
    {
        $data = $request->validate(
            $this->rules(coverIsRequired: false),
            $this->messages(),
        );

        $previousCoverPath = $buku->gambar_cover;
        $newCoverPath = null;

        // Tanpa unggahan baru, kolom gambar_cover tidak disentuh sehingga cover lama dipertahankan.
        unset($data['gambar_cover']);

        if ($request->hasFile('gambar_cover')) {
            $newCoverPath = $request->file('gambar_cover')->store(self::COVER_DIRECTORY, 'public');
            $data['gambar_cover'] = $newCoverPath;
        }

        try {
            $buku->update($data);
        } catch (Throwable $exception) {
            if ($newCoverPath) {
                Storage::disk('public')->delete($newCoverPath);
            }

            throw $exception;
        }

        // File lama baru dihapus setelah data baru berhasil disimpan.
        if ($newCoverPath && filled($previousCoverPath)) {
            Storage::disk('public')->delete($previousCoverPath);
        }

        return redirect()->route('buku');
    }

    public function downloadCover(Buku $buku)
    {
        $coverPath = $buku->gambar_cover;

        abort_if(
            blank($coverPath) || ! Storage::disk('public')->exists($coverPath),
            404,
        );

        $extension = pathinfo($coverPath, PATHINFO_EXTENSION);
        $slug = Str::slug($buku->judul) ?: 'buku-'.$buku->id;

        return Storage::disk('public')->download($coverPath, 'cover-'.$slug.'.'.$extension);
    }

    public function destroy(Buku $buku)
    {
        if ($buku->gambar_cover) {
            Storage::disk('public')->delete($buku->gambar_cover);
        }

        $buku->delete();

        return redirect()->route('buku');
    }

    private function rules(bool $coverIsRequired): array
    {
        return [
            'judul' => ['required', 'max:255'],
            'harga' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['required', 'max:255'],
            'genre_id' => ['required', 'exists:genres,id'],
            'gambar_cover' => [
                $coverIsRequired ? 'required' : 'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ];
    }

    private function messages(): array
    {
        return [
            'genre_id.required' => 'Genre wajib dipilih.',
            'genre_id.exists' => 'Genre yang dipilih tidak valid.',
            'gambar_cover.required' => 'Cover buku wajib diunggah.',
            'gambar_cover.file' => 'Cover buku harus berupa file.',
            'gambar_cover.uploaded' => 'Cover buku gagal diunggah. Pastikan ukurannya tidak lebih dari 2 MB.',
            'gambar_cover.mimes' => 'Cover buku harus berformat JPG, JPEG, PNG, atau WebP.',
            'gambar_cover.max' => 'Ukuran cover buku maksimal 2 MB.',
        ];
    }
}