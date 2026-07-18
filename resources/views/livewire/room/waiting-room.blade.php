<div wire:poll.2s="refreshRoom">
    {{-- Waiting Room --}}
    <div class="flex flex-col items-center py-10 sm:py-16">

        {{-- Room Code Besar --}}
        <div class="mb-10 text-center">
            <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-gray-500">Kode Room</p>

            {{-- Room Code + Tombol Copy --}}
            <div
                x-data="{ copied: false }"
                class="relative inline-flex items-center gap-3"
            >
                <span class="font-mono text-5xl sm:text-7xl font-extrabold tracking-[0.2em] text-white select-all">
                    {{ $room->room_code }}
                </span>

                {{-- Tombol Copy --}}
                <button
                    @click="
                        navigator.clipboard.writeText('{{ $room->room_code }}');
                        copied = true;
                        setTimeout(() => copied = false, 2000);
                        window.dispatchEvent(new CustomEvent('toast', {
                            detail: { message: 'Kode room disalin!', type: 'success' }
                        }));
                    "
                    class="absolute -right-10 top-1/2 -translate-y-1/2 flex h-8 w-8 items-center justify-center
                           rounded-lg border border-white/10 bg-white/5 text-gray-500 transition
                           hover:bg-white/10 hover:text-gray-300 hover:border-white/20 active:scale-90"
                    title="Salin kode room"
                >
                    <span x-show="!copied">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                    </span>
                    <span x-show="copied" class="text-emerald-400">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </span>
                </button>
            </div>

            <p class="mt-3 text-sm text-gray-500">Bagikan kode ini ke temanmu</p>
        </div>


        {{-- Card Utama --}}
        <div class="w-full max-w-sm">
            <div class="rounded-2xl border border-white/10 bg-white/5 overflow-hidden">

                {{-- Header Card --}}
                <div class="border-b border-white/10 px-5 py-3.5 flex items-center justify-between">
                    <span class="text-sm font-semibold text-gray-300">Pemain</span>
                    <span class="text-xs text-gray-500 tabular-nums">{{ $playerCount }}/2</span>
                </div>

                {{-- Daftar Pemain --}}
                <div class="divide-y divide-white/5">

                    @foreach ($players as $player)
                        <div class="flex items-center gap-3 px-5 py-4">
                            {{-- Avatar huruf pertama --}}
                            <div class="flex-shrink-0 h-9 w-9 rounded-full flex items-center justify-center font-bold text-sm
                                {{ $player->is_host ? 'bg-indigo-500/20 text-indigo-300' : 'bg-violet-500/20 text-violet-300' }}">
                                {{ strtoupper(mb_substr($player->nickname, 0, 1)) }}
                            </div>

                            <div class="flex-1 min-w-0">
                                {{-- Nickname --}}
                                <div class="flex items-center gap-2">
                                    <span class="font-medium text-white truncate">{{ $player->nickname }}</span>
                                    {{-- Badge kamu --}}
                                    @if ($currentPlayer && $currentPlayer->id === $player->id)
                                        <span class="text-xs text-gray-500">(kamu)</span>
                                    @endif
                                </div>
                                {{-- Badge Host / Player --}}
                                <span class="text-xs font-medium {{ $player->is_host ? 'text-indigo-400' : 'text-violet-400' }}">
                                    {{ $player->is_host ? 'Host' : 'Player' }}
                                </span>
                            </div>

                            {{-- Simbol X/O --}}
                            <div class="font-bold text-lg {{ $player->symbol === 'X' ? 'text-indigo-400' : 'text-violet-400' }}">
                                {{ $player->symbol }}
                            </div>
                        </div>
                    @endforeach

                    {{-- Slot kosong jika belum ada player kedua --}}
                    @if ($playerCount < 2)
                        <div class="flex items-center gap-3 px-5 py-4">
                            <div class="flex-shrink-0 h-9 w-9 rounded-full border-2 border-dashed border-white/20 flex items-center justify-center">
                                <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    {{-- Animasi titik-titik waiting --}}
                                    <span class="text-sm text-gray-500 italic">Waiting for Player</span>
                                    <span class="flex gap-0.5">
                                        <span class="inline-block w-1 h-1 rounded-full bg-gray-500 animate-bounce" style="animation-delay: 0ms"></span>
                                        <span class="inline-block w-1 h-1 rounded-full bg-gray-500 animate-bounce" style="animation-delay: 150ms"></span>
                                        <span class="inline-block w-1 h-1 rounded-full bg-gray-500 animate-bounce" style="animation-delay: 300ms"></span>
                                    </span>
                                </div>
                                <span class="text-xs text-gray-600">Player</span>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Footer: Tombol Start Game (hanya host) --}}
                @if ($isHost)
                    <div class="border-t border-white/10 px-5 py-4">
                        <button
                            wire:click="startGame"
                            wire:loading.attr="disabled"
                            @disabled(! $isFull)
                            class="w-full rounded-xl py-2.5 text-sm font-semibold transition active:scale-95
                                {{ $isFull
                                    ? 'bg-emerald-600 text-white hover:bg-emerald-500 shadow-lg shadow-emerald-500/20'
                                    : 'bg-white/5 text-gray-500 cursor-not-allowed' }}"
                        >
                            <span wire:loading.remove wire:target="startGame">
                                @if ($isFull)
                                    🚀 Start Game
                                @else
                                    Menunggu player kedua...
                                @endif
                            </span>
                            <span wire:loading wire:target="startGame" class="inline-flex items-center gap-2 justify-center">
                                <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                                </svg>
                                Memulai...
                            </span>
                        </button>
                        @if (! $isFull)
                            <p class="mt-2 text-center text-xs text-gray-600">Game dimulai setelah 2 pemain bergabung</p>
                        @endif
                    </div>
                @endif

            </div>{{-- end card --}}

            {{-- Info polling --}}
            @if (! $isFull && ! $isHost)
                <p class="mt-4 text-center text-xs text-gray-600">
                    Menunggu host untuk memulai game...
                </p>
            @endif

        </div>{{-- end max-w-sm --}}

    </div>
</div>
