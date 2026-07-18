<x-app-layout title="Gabung Room">

    <div class="flex flex-col items-center py-12">

        {{-- Header --}}
        <div class="text-center mb-8">
            <div class="mb-3 inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-violet-500/15 text-violet-400">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-white">Gabung Room</h1>
            <p class="mt-2 text-gray-400">Masukkan kode room dari temanmu dan pilih nickname.</p>
        </div>

        {{-- Livewire Component --}}
        <div class="w-full max-w-md">
            @livewire('room.join-room')
        </div>

        {{-- Link balik --}}
        <a href="{{ route('home') }}" class="mt-6 text-sm text-gray-500 hover:text-gray-300 transition">
            &larr; Kembali ke Home
        </a>
    </div>

</x-app-layout>
