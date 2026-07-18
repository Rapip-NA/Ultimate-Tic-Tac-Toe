<x-app-layout title="Home">
    <x-slot name="description">Ultimate Tic-Tac-Toe — Game multiplayer strategis. Buat room atau bergabung dengan teman!</x-slot>

    {{-- Hero Section --}}
    <section class="flex flex-col items-center text-center py-16 sm:py-24">

        {{-- Dekorasi background --}}
        <div class="absolute inset-0 -z-10 overflow-hidden pointer-events-none">
            <div class="absolute top-1/4 left-1/2 -translate-x-1/2 w-[600px] h-[600px] rounded-full bg-indigo-600/10 blur-3xl"></div>
        </div>

        {{-- Badge --}}
        <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-indigo-500/30 bg-indigo-500/10 px-4 py-1.5 text-sm text-indigo-300">
            <span class="inline-block w-2 h-2 rounded-full bg-indigo-400 animate-pulse"></span>
            Multiplayer &middot; Real-time
        </div>

        {{-- Judul --}}
        <h1 class="text-5xl sm:text-7xl font-extrabold tracking-tight mb-4">
            <span class="bg-gradient-to-r from-indigo-400 via-violet-400 to-pink-400 bg-clip-text text-transparent">
                Ultimate
            </span>
            <br>
            <span class="text-white">Tic-Tac-Toe</span>
        </h1>

        {{-- Deskripsi --}}
        <p class="mt-4 max-w-xl text-lg text-gray-400 leading-relaxed">
            Bukan sekadar X dan O. Mainkan <strong class="text-white">9 papan sekaligus</strong>,
            kuasai strategi, dan kalahkan lawan dalam game papan paling menantang.
        </p>

        {{-- CTA Buttons --}}
        <div class="mt-10 flex flex-col sm:flex-row items-center gap-4">
            <a href="{{ route('room.create') }}"
               class="group relative inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-8 py-3.5 text-base font-semibold text-white shadow-lg shadow-indigo-500/25 transition hover:bg-indigo-500 hover:shadow-indigo-500/40 hover:-translate-y-0.5 active:translate-y-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Buat Room
            </a>
            <a href="{{ route('room.join') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-white/15 bg-white/5 px-8 py-3.5 text-base font-semibold text-white transition hover:bg-white/10 hover:border-white/25 hover:-translate-y-0.5 active:translate-y-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                </svg>
                Gabung Room
            </a>
        </div>
    </section>

    {{-- Feature Cards --}}
    <section class="mt-4 grid sm:grid-cols-3 gap-4">
        <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <div class="mb-3 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-500/15 text-indigo-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3H5a2 2 0 00-2 2v4m6-6h10a2 2 0 012 2v4M9 3v18m0 0h10a2 2 0 002-2V9M9 21H5a2 2 0 01-2-2V9m0 0h18"/>
                </svg>
            </div>
            <h3 class="font-semibold text-white mb-1">9 Sub-board</h3>
            <p class="text-sm text-gray-400">Setiap langkah menentukan sub-board berikutnya. Strategi di atas strategi.</p>
        </div>

        <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <div class="mb-3 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-violet-500/15 text-violet-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
            <h3 class="font-semibold text-white mb-1">Real-time</h3>
            <p class="text-sm text-gray-400">Giliran langsung terupdate tanpa refresh. Bermain mulus bersama lawan.</p>
        </div>

        <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
            <div class="mb-3 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-pink-500/15 text-pink-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <h3 class="font-semibold text-white mb-1">Tanpa Akun</h3>
            <p class="text-sm text-gray-400">Cukup masukkan nickname. Langsung main, tidak perlu daftar.</p>
        </div>
    </section>
</x-app-layout>
