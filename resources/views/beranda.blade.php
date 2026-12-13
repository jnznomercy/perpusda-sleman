<x-layout>
    <main class="min-h-[calc(100vh-4.5rem)] bg-slate-50 px-5 py-12 sm:px-8 sm:py-16 lg:px-12">
        <div class="mx-auto max-w-7xl">
            <h1 class="text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl">Ini adalah Beranda</h1>
            <h3 class="text-lg">{{ auth()->user()->name }}</h3>
            <h3 class="text-lg">{{ auth()->user()->userProfile->bio }}</h3>
        </div>
    </main>
</x-layout>
