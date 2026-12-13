<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Genre;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BukuController extends Controller
{
    public function index()
    {
        return view('buku.index', [
            'bukuList' => Buku::with('genre')->latest()->get(),
        ]);
    }
    public function create()
    {
        return view("buku.create", [
            'genreList' => Genre::orderBy('name')->get(),

        ]);     
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => ['required', 'max:255'],
            'harga' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['required', 'max:255'],
            'genre_id' => ['required', 'exists:genres,id'],
            'gambar_cover' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $data['gambar_cover'] = $request->file('gambar_cover')->store('buku/cover', 'public');

        Buku::create($data);

        return redirect()->route('buku');
    }
    public function edit(Buku $buku)    
    {
        return view("buku.edit",[
            'buku'=> $buku,
            'genreList'=> Genre::orderBy('name')->get()
        ]);
        
    }

    public function show(string $id)
    {
        return 'Detail buku '.$id;
    }

    public function update(Request $request, Buku $buku)
    {
        $data = $request->validate([
            'judul' => ['required', 'max:255'],
            'harga' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['required', 'max:255'],
            'genre_id' => ['required', 'exists:genres,id'],
            'gambar_cover' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        $coverLama = $buku->gambar_cover;

        if ($request->hasFile('gambar_cover')) {
            $data['gambar_cover'] = $request->file('gambar_cover')->store('buku/cover', 'public');
        } else {
            unset($data['gambar_cover']);
        }

        $buku->update($data);

        if (isset($data['gambar_cover']) && $coverLama) {
            Storage::disk('public')->delete($coverLama);
        }

        return redirect()->route('buku');
    }

    public function downloadCover(Buku $buku)
    {
        $disk = Storage::disk('public');

        abort_unless($buku->gambar_cover && $disk->exists($buku->gambar_cover), 404);

        $namaFile = (Str::slug($buku->judul) ?: 'cover-buku').'.'.pathinfo($buku->gambar_cover, PATHINFO_EXTENSION);

        return $disk->download($buku->gambar_cover, $namaFile);
    }

    public function destroy(Buku $buku)
    {
        if($buku->gambar_cover) {
            Storage::disk('public')->delete($buku->gambar_cover);
        }
        $buku->delete();
        return redirect()->route('buku');
    }
}
