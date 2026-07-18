<div class="relative" wire:poll.1s="handleGameMoved">

    {{-- ================================================================
         GAME OVER OVERLAY: Muncul ketika game selesai
    ================================================================ --}}
    @if ($gameWinner)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4"
             style="background: rgba(3, 7, 18, 0.88); backdrop-filter: blur(12px);">
            <div class="w-full max-w-sm">

                {{-- Card popup --}}
                <div class="rounded-3xl border border-white/15 bg-gray-900/90 p-8 text-center shadow-2xl">

                    @if ($gameWinner === 'draw')
                        {{-- === SERI === --}}
                        <div class="text-6xl mb-5 animate-bounce">🤝</div>
                        <h2 class="text-3xl font-extrabold text-white mb-2">Game Draw!</h2>
                        <p class="text-gray-400 text-sm mb-8">Tidak ada yang menang kali ini. Coba lagi?</p>

                    @else
                        {{-- === ADA PEMENANG === --}}
                        @php $winnerPlayer = $gameWinner === 'X' ? $playerX : $playerO; @endphp

                        <div class="text-6xl mb-4">🎉</div>

                        {{-- Simbol pemenang --}}
                        <div class="mb-3 inline-flex h-16 w-16 items-center justify-center rounded-2xl
                            {{ $gameWinner === 'X' ? 'bg-indigo-500/20 text-indigo-400' : 'bg-violet-500/20 text-violet-400' }}
                            font-extrabold text-4xl">
                            {{ $gameWinner === 'X' ? '✕' : '○' }}
                        </div>

                        <h2 class="text-3xl font-extrabold text-white mt-3 mb-1">
                            {{ $winnerPlayer?->nickname }} Menang!
                        </h2>
                        <p class="text-sm {{ $gameWinner === 'X' ? 'text-indigo-400' : 'text-violet-400' }} mb-8">
                            Player {{ $gameWinner }} memenangkan permainan
                        </p>
                    @endif

                    {{-- Divider --}}
                    <div class="border-t border-white/10 mb-6"></div>

                    {{-- Rematch Section --}}
                    @if (! $myVoted)
                        {{-- Belum vote --}}
                        <button
                            wire:click="voteRematch"
                            wire:loading.attr="disabled"
                            class="w-full rounded-xl bg-emerald-600 py-3 text-sm font-bold text-white
                                   transition hover:bg-emerald-500 active:scale-95 disabled:opacity-60
                                   shadow-lg shadow-emerald-500/20 mb-3"
                        >
                            <span wire:loading.remove wire:target="voteRematch">
                                🔄 Main Lagi
                            </span>
                            <span wire:loading wire:target="voteRematch"
                                  class="inline-flex items-center gap-2 justify-center">
                                <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                                </svg>
                                Mengirim vote...
                            </span>
                        </button>

                        @if ($voteCount > 0)
                            <p class="text-xs text-amber-400">
                                ⏳ Lawan sudah siap! Setujukah kamu?
                            </p>
                        @else
                            <p class="text-xs text-gray-600">
                                Kedua pemain harus setuju untuk main lagi
                            </p>
                        @endif

                    @else
                        {{-- Sudah vote, menunggu lawan --}}
                        <div class="rounded-xl bg-white/5 border border-white/10 px-4 py-3 mb-3">
                            <div class="flex items-center justify-center gap-2 text-sm text-emerald-400 font-medium mb-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Kamu sudah setuju!
                            </div>
                            <div class="flex items-center justify-center gap-1.5 text-xs text-gray-500">
                                Menunggu
                                <span class="flex gap-0.5">
                                    <span class="inline-block w-1 h-1 rounded-full bg-gray-500 animate-bounce" style="animation-delay: 0ms"></span>
                                    <span class="inline-block w-1 h-1 rounded-full bg-gray-500 animate-bounce" style="animation-delay: 150ms"></span>
                                    <span class="inline-block w-1 h-1 rounded-full bg-gray-500 animate-bounce" style="animation-delay: 300ms"></span>
                                </span>
                                lawan untuk setuju
                            </div>
                        </div>
                    @endif

                    {{-- Tombol keluar --}}
                    <a href="{{ route('home') }}"
                       class="inline-flex items-center gap-1.5 text-xs text-gray-600 hover:text-gray-400 transition mt-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Keluar ke Home
                    </a>

                </div>
            </div>
        </div>
    @endif


    {{-- ================================================================
         HEADER: Informasi room dan pemain
    ================================================================ --}}
    <div class="mb-6">
        <div class="flex items-center justify-center gap-2 mb-5">
            <span class="text-xs font-semibold uppercase tracking-widest text-gray-600">Room</span>

            <div x-data="{ copied: false }" class="relative inline-flex items-center gap-1.5">
                <span class="font-mono text-sm font-bold text-gray-400 tracking-widest">{{ $room->room_code }}</span>

                {{-- Tombol copy room code --}}
                <button
                    @click="
                        navigator.clipboard.writeText('{{ $room->room_code }}');
                        copied = true;
                        setTimeout(() => copied = false, 2000);
                        window.dispatchEvent(new CustomEvent('toast', {
                            detail: { message: 'Kode room disalin!', type: 'success' }
                        }));
                    "
                    class="flex h-5 w-5 items-center justify-center rounded text-gray-600
                           hover:text-gray-300 transition-all duration-150 active:scale-90"
                    title="Salin kode room"
                >
                    <span x-show="!copied">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                    </span>
                    <span x-show="copied" class="text-emerald-400">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </span>
                </button>
            </div>
        </div>

        {{-- Player info bar --}}
        <div class="mx-auto max-w-lg">
            <div class="flex items-center justify-between rounded-2xl border border-white/10 bg-white/5 p-1">

                {{-- Player X --}}
                <div @class([
                    'flex items-center gap-2.5 rounded-xl px-4 py-2.5 flex-1 transition-all duration-300',
                    'bg-indigo-600/20 ring-1 ring-inset ring-indigo-500/40' => $currentTurnPlayer?->symbol === 'X' && ! $gameWinner,
                ])>
                    <div class="flex-shrink-0 h-8 w-8 rounded-full bg-indigo-500/20 flex items-center justify-center font-bold text-sm text-indigo-400 select-none">
                        X
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-white truncate">{{ $playerX?->nickname ?? '—' }}</p>
                        <p class="text-xs text-gray-500">{{ $playerX?->is_host ? 'Host' : 'Player' }}</p>
                    </div>
                    @if ($currentTurnPlayer?->symbol === 'X' && ! $gameWinner)
                        <div class="ml-auto flex-shrink-0">
                            <span class="inline-flex items-center gap-1 text-xs font-medium text-indigo-400">
                                <span class="inline-block w-1.5 h-1.5 rounded-full bg-indigo-400 animate-pulse"></span>
                                Giliran
                            </span>
                        </div>
                    @endif
                </div>

                {{-- Separator VS --}}
                <div class="px-3 flex-shrink-0">
                    <span class="text-xs font-bold text-gray-600">VS</span>
                </div>

                {{-- Player O --}}
                <div @class([
                    'flex items-center gap-2.5 rounded-xl px-4 py-2.5 flex-1 justify-end flex-row-reverse transition-all duration-300',
                    'bg-violet-600/20 ring-1 ring-inset ring-violet-500/40' => $currentTurnPlayer?->symbol === 'O' && ! $gameWinner,
                ])>
                    <div class="flex-shrink-0 h-8 w-8 rounded-full bg-violet-500/20 flex items-center justify-center font-bold text-sm text-violet-400 select-none">
                        O
                    </div>
                    <div class="min-w-0 text-right">
                        <p class="text-sm font-semibold text-white truncate">{{ $playerO?->nickname ?? 'Menunggu...' }}</p>
                        <p class="text-xs text-gray-500">{{ $playerO?->is_host ? 'Host' : 'Player' }}</p>
                    </div>
                    @if ($currentTurnPlayer?->symbol === 'O' && ! $gameWinner)
                        <div class="mr-auto flex-shrink-0">
                            <span class="inline-flex items-center gap-1 text-xs font-medium text-violet-400">
                                <span class="inline-block w-1.5 h-1.5 rounded-full bg-violet-400 animate-pulse"></span>
                                Giliran
                            </span>
                        </div>
                    @endif
                </div>

            </div>

            {{-- Info giliran --}}
            @if (! $gameWinner)
                <p class="mt-2 text-center text-xs {{ $isMyTurn ? 'text-emerald-400 font-medium' : 'text-gray-600' }}">
                    @if ($isMyTurn)
                        ✅ Giliran kamu — pilih cell mana saja
                    @else
                        Menunggu giliran {{ $currentTurnPlayer?->nickname }}...
                    @endif
                </p>
            @endif
        </div>
    </div>

    {{-- ================================================================
         GAME BOARD: 9 sub-board dalam grid 3×3, fully responsive
    ================================================================ --}}
    <div class="flex justify-center">
        {{--
            Kontainer board: max-width 540px, tapi mengecil di layar kecil.
            Lebar sub-board = (100% - gap - padding) / 3, tidak ada min-width fixed.
        --}}
        <div
            class="w-full max-w-[540px] grid grid-cols-3"
            style="gap: 6px; padding: 6px;
                   background: rgba(99, 102, 241, 0.12);
                   border-radius: 16px;
                   border: 1px solid rgba(99, 102, 241, 0.2);"
            wire:loading.class="opacity-60 pointer-events-none"
            wire:target="clickCell"
        >
            @foreach ($gameState['boards'] as $boardIndex => $board)
                @php
                    $boardWinner   = $boardWinners[$boardIndex] ?? null;
                    $boardIsDone   = $boardWinner !== null;
                    $boardColor    = $boardWinner === 'X' ? 'indigo' : ($boardWinner === 'O' ? 'violet' : null);
                    $canPlayBoard  = ! $boardIsDone && ! $gameWinner;
                @endphp

                {{-- Sub-board --}}
                <div
                    class="relative grid grid-cols-3 rounded-xl overflow-hidden transition-opacity duration-200
                        {{ $canPlayBoard
                            ? 'ring-1 ring-inset ring-white/10'
                            : ($boardIsDone ? 'opacity-80' : 'opacity-50') }}"
                    style="gap: 2px; padding: 3px; background: rgba(255, 255, 255, 0.03);"
                >
                    @foreach ($board as $cellIndex => $cellValue)
                        @php
                            $canClickCell = $isMyTurn && $canPlayBoard && $cellValue === null;
                        @endphp

                        {{-- Cell: aspect-square untuk proporsional di semua ukuran layar --}}
                        <button
                            wire:click="clickCell({{ $boardIndex }}, {{ $cellIndex }})"
                            @disabled(! $canClickCell)
                            class="group relative flex items-center justify-center aspect-square w-full
                                   rounded-md select-none transition-all duration-100
                                   focus:outline-none focus-visible:ring-1 focus-visible:ring-indigo-400
                                   {{ $cellValue === null ? 'bg-white/[0.04]' : 'bg-transparent' }}
                                   {{ $canClickCell
                                        ? 'hover:bg-white/[0.09] hover:scale-95 cursor-pointer'
                                        : 'cursor-default' }}"
                        >
                            {{-- Simbol X --}}
                            @if ($cellValue === 'X')
                                <span class="text-indigo-400 font-extrabold drop-shadow-sm select-none leading-none
                                             text-[clamp(11px,4vw,20px)] sm:text-[clamp(14px,2.5vw,22px)]">
                                    ✕
                                </span>
                            {{-- Simbol O --}}
                            @elseif ($cellValue === 'O')
                                <span class="text-violet-400 font-extrabold drop-shadow-sm select-none leading-none
                                             text-[clamp(11px,4vw,20px)] sm:text-[clamp(14px,2.5vw,22px)]">
                                    ○
                                </span>
                            {{-- Cell kosong: hint simbol saat hover --}}
                            @elseif ($canClickCell)
                                <span class="opacity-0 group-hover:opacity-20 transition-opacity duration-100
                                             font-extrabold select-none leading-none
                                             text-[clamp(11px,4vw,20px)] sm:text-[clamp(14px,2.5vw,22px)]
                                             {{ $currentTurnPlayer?->symbol === 'X' ? 'text-indigo-400' : 'text-violet-400' }}">
                                    {{ $currentTurnPlayer?->symbol === 'X' ? '✕' : '○' }}
                                </span>
                            @endif
                        </button>
                    @endforeach

                    {{-- Overlay sub-board dimenangkan X atau O → animate-board-win --}}
                    @if ($boardWinner === 'X' || $boardWinner === 'O')
                        <div class="absolute inset-0 flex items-center justify-center rounded-xl
                            {{ $boardColor === 'indigo' ? 'bg-indigo-500/30' : 'bg-violet-500/30' }}">
                            <span class="animate-board-win font-extrabold drop-shadow-lg select-none leading-none
                                {{ $boardColor === 'indigo' ? 'text-indigo-300' : 'text-violet-300' }}
                                text-[clamp(24px,7vw,42px)] sm:text-[clamp(28px,5vw,44px)]">
                                {{ $boardWinner === 'X' ? '✕' : '○' }}
                            </span>
                        </div>
                    {{-- Overlay sub-board seri --}}
                    @elseif ($boardWinner === 'draw')
                        <div class="absolute inset-0 flex items-center justify-center rounded-xl bg-white/5">
                            <span class="text-gray-600 font-bold select-none text-[clamp(16px,4vw,26px)] sm:text-[clamp(20px,3vw,28px)]">
                                =
                            </span>
                        </div>
                    @endif

                </div>{{-- end sub-board --}}
            @endforeach
        </div>
    </div>

    {{-- ================================================================
         LEGEND
    ================================================================ --}}
    @if (! $gameWinner)
        <div class="mt-6 flex flex-wrap items-center justify-center gap-4 text-xs text-gray-600">
            <div class="flex items-center gap-1.5">
                <span class="text-indigo-400 font-bold">✕</span>
                <span>= Player X</span>
            </div>
            <div class="flex items-center gap-1.5">
                <span class="text-violet-400 font-bold">○</span>
                <span>= Player O</span>
            </div>
            <div class="flex items-center gap-1.5">
                <div class="w-3 h-3 rounded bg-indigo-500/30 ring-1 ring-inset ring-indigo-500/40"></div>
                <span>Board dimenangkan X</span>
            </div>
            <div class="flex items-center gap-1.5">
                <div class="w-3 h-3 rounded bg-violet-500/30 ring-1 ring-inset ring-violet-500/40"></div>
                <span>Board dimenangkan O</span>
            </div>
        </div>
    @endif

</div>
