<div>
    {{-- Flash success message --}}
    @if (session()->has('success'))
        <div class="mb-6 flex items-start gap-3 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300">
            <svg class="mt-0.5 w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    {{-- Error message dari service --}}
    @if ($errorMessage)
        <div class="mb-6 flex items-start gap-3 rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-300">
            <svg class="mt-0.5 w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ $errorMessage }}
        </div>
    @endif

    {{-- Form --}}
    <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
        <form wire:submit="createRoom">
            {{-- Input Nickname --}}
            <div class="mb-5">
                <label for="nickname" class="mb-1.5 block text-sm font-medium text-gray-300">
                    Nickname <span class="text-red-400">*</span>
                </label>
                <input
                    id="nickname"
                    type="text"
                    wire:model="nickname"
                    placeholder="Masukkan nickname kamu..."
                    maxlength="20"
                    autocomplete="off"
                    class="w-full rounded-xl border px-4 py-2.5 text-sm bg-gray-900 text-white placeholder-gray-500
                           transition focus:outline-none focus:ring-2
                           {{ $errors->has('nickname') ? 'border-red-500 focus:ring-red-500/30' : 'border-white/10 focus:border-indigo-500 focus:ring-indigo-500/20' }}"
                >
                @error('nickname')
                    <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit --}}
            <button
                type="submit"
                wire:loading.attr="disabled"
                class="w-full rounded-xl bg-indigo-600 py-2.5 text-sm font-semibold text-white transition
                       hover:bg-indigo-500 disabled:opacity-60 disabled:cursor-not-allowed
                       active:scale-95"
            >
                <span wire:loading.remove>Buat Room</span>
                <span wire:loading class="inline-flex items-center gap-2">
                    <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                    </svg>
                    Membuat room...
                </span>
            </button>
        </form>
    </div>
</div>
