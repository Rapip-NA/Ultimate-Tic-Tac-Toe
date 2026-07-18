<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $description ?? 'Ultimate Tic-Tac-Toe — Game multiplayer strategis 9 papan sekaligus!' }}">
    <title>{{ isset($title) ? $title . ' — ' : '' }}Ultimate Tic-Tac-Toe</title>

    {{-- Google Fonts: Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="h-full bg-gray-950 text-white font-inter antialiased">

    {{-- Navbar --}}
    <header class="sticky top-0 z-50 border-b border-white/10 bg-gray-950/80 backdrop-blur-md">
        <nav class="mx-auto flex max-w-5xl items-center justify-between px-4 py-3 sm:px-6">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                <div class="grid grid-cols-3 gap-0.5 w-7 h-7 transition-transform duration-200 group-hover:scale-110 group-hover:rotate-6">
                    @for ($i = 0; $i < 9; $i++)
                        <div class="rounded-sm {{ $i % 2 === 0 ? 'bg-indigo-500' : 'bg-violet-500' }}"></div>
                    @endfor
                </div>
                <span class="text-lg font-bold tracking-tight">
                    <span class="text-indigo-400">Ultimate</span>
                    <span class="text-white">TTT</span>
                </span>
            </a>

            {{-- Navigasi --}}
            <div class="flex items-center gap-1">
                <a href="{{ route('home') }}"
                   class="rounded-lg px-3 py-1.5 text-sm font-medium text-gray-400 transition-all duration-150 hover:bg-white/5 hover:text-white {{ request()->routeIs('home') ? '!text-white bg-white/5' : '' }}">
                    Home
                </a>
            </div>
        </nav>
    </header>

    {{-- Konten Utama --}}
    <main class="mx-auto max-w-5xl px-4 py-10 sm:px-6">
        {{ $slot }}
    </main>

    {{-- Footer minimal --}}
    <footer class="border-t border-white/5 py-6 text-center text-xs text-gray-600">
        Ultimate Tic-Tac-Toe &copy; {{ date('Y') }}
    </footer>

    {{-- ============================================================
         TOAST NOTIFICATION SYSTEM (Alpine.js + CustomEvent)
         Cara pakai dari JS: window.dispatchEvent(new CustomEvent('toast', {
             detail: { message: 'Berhasil!', type: 'success' }
         }))
         Cara pakai dari Livewire: $this->dispatch('toast', message: '...', type: 'success')
    ============================================================ --}}
    <div
        x-data="{
            toasts: [],
            add(toast) {
                const id = Date.now();
                this.toasts.push({ ...toast, id });
                setTimeout(() => this.remove(id), 3000);
            },
            remove(id) {
                this.toasts = this.toasts.filter(t => t.id !== id);
            }
        }"
        @toast.window="add($event.detail)"
        class="fixed bottom-4 right-4 z-[100] flex flex-col gap-2 pointer-events-none"
        style="max-width: calc(100vw - 2rem);"
    >
        <template x-for="toast in toasts" :key="toast.id">
            <div
                class="animate-toast-in flex items-center gap-3 rounded-xl border px-4 py-3 text-sm font-medium shadow-2xl pointer-events-auto"
                :class="{
                    'border-emerald-500/40 bg-gray-900 text-emerald-300': toast.type === 'success',
                    'border-red-500/40 bg-gray-900 text-red-300': toast.type === 'error',
                    'border-indigo-500/40 bg-gray-900 text-indigo-300': toast.type === 'info',
                    'border-white/15 bg-gray-900 text-gray-300': ! toast.type,
                }"
            >
                {{-- Icon --}}
                <span x-show="toast.type === 'success'" class="text-emerald-400 flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </span>
                <span x-show="toast.type === 'error'" class="text-red-400 flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </span>
                <span x-show="toast.type === 'info' || ! toast.type" class="text-indigo-400 flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>

                <span x-text="toast.message" class="flex-1 min-w-0"></span>

                {{-- Close --}}
                <button @click="remove(toast.id)" class="flex-shrink-0 text-gray-600 hover:text-gray-300 transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </template>
    </div>

    @livewireScripts
</body>
</html>
