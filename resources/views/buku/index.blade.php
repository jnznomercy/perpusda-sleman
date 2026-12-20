<x-layout>
    <main class="min-h-[calc(100vh-4.5rem)] bg-slate-50">
        <div class="mx-auto max-w-7xl px-5 py-12 sm:px-8 sm:py-16 lg:px-12">
            <header class="mb-10 max-w-2xl">
                <h1 class="text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">Ini adalah buku</h1>
                <p class="mt-3 text-base leading-7 text-slate-600">Jelajahi koleksi buku pilihan kami di Perpusda Sleman</p>
                <div aria-hidden="true" class="mt-6 h-1 w-16 rounded-full bg-gradient-to-r from-red-500 to-red-300"></div>
            </header>

            <div class="flex justify-end mb-5">
                <a href="{{ route('buku.create') }}" class="bg-sky-600 hover:bg-sky-700 px-4 py-2.5 rounded-xl text-white font-semibold shadow-sm transition">
                    + Tambah Buku
                </a>
            </div>

            <section class="mb-8 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6" aria-label="Cari dan filter buku">
                <form action="{{ route('buku') }}" method="GET" class="space-y-5">
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
                        <div class="space-y-2 md:col-span-4">
                            <label for="q" class="block text-sm font-medium text-slate-700">Cari buku</label>
                            <input type="search" id="q" name="q" value="{{ old('q', $filters['q']) }}" maxlength="100"
                                placeholder="Cari judul atau deskripsi buku..."
                                class="min-h-11 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10">
                            @error('q')
                                <p role="alert" class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-2">
                            <label for="genre_id" class="block text-sm font-medium text-slate-700">Genre</label>
                            <select id="genre_id" name="genre_id"
                                class="min-h-11 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10">
                                <option value="">Semua Genre</option>
                                @foreach ($genreList as $genre)
                                    <option value="{{ $genre->id }}" @selected((string) old('genre_id', $filters['genre_id']) === (string) $genre->id)>
                                        {{ $genre->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('genre_id')
                                <p role="alert" class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-2">
                            <label for="harga_min" class="block text-sm font-medium text-slate-700">Harga minimum</label>
                            <input type="number" id="harga_min" name="harga_min" value="{{ old('harga_min', $filters['harga_min']) }}" min="0"
                                class="min-h-11 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10">
                            @error('harga_min')
                                <p role="alert" class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-2">
                            <label for="harga_max" class="block text-sm font-medium text-slate-700">Harga maksimum</label>
                            <input type="number" id="harga_max" name="harga_max" value="{{ old('harga_max', $filters['harga_max']) }}" min="0"
                                class="min-h-11 w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10">
                            @error('harga_max')
                                <p role="alert" class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-end gap-3">
                            <button type="submit"
                                class="inline-flex min-h-11 flex-1 items-center justify-center rounded-lg bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-sky-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                                Cari buku
                            </button>
                            <a href="{{ route('buku') }}"
                                class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                                Reset
                            </a>
                        </div>
                    </div>
                </form>
            </section>

            <div class="mb-5 text-sm text-slate-600" role="status" aria-live="polite">
                @if ($bukuList->total() > 0)
                    Menampilkan {{ $bukuList->firstItem() }}–{{ $bukuList->lastItem() }} dari {{ $bukuList->total() }} buku
                @else
                    Tidak ada buku yang cocok dengan pencarian atau filter ini.
                @endif
            </div>

            @if ($bukuList->count() > 0)
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($bukuList as $buku)
                        <x-card :buku="$buku" />
                    @endforeach
                </div>

                @if ($bukuList->hasPages())
                    <nav class="mt-8" aria-label="Navigasi halaman buku">
                        {{ $bukuList->links() }}
                    </nav>
                @endif
            @else
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center">
                    <h2 class="text-lg font-semibold text-slate-900">Buku tidak ditemukan</h2>
                    <p class="mt-2 text-sm text-slate-600">Coba ubah kata kunci atau pilihan filter, lalu cari kembali.</p>
                    @if ($hasFilters)
                        <a href="{{ route('buku') }}"
                            class="mt-5 inline-flex min-h-10 items-center justify-center rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-sky-700">
                            Hapus pencarian dan filter
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </main>
</x-layout>