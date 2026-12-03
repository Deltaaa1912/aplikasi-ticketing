<div x-data="{
        open: false,
        top: 0,
        left: 0,
        toggleMenu() {
            if (this.open) { this.open = false; return; }
            const rect = this.$refs.trigger.getBoundingClientRect();
            const menuH = {{ !empty($resetUrl) ? 124 : 84 }};
            const openUp = (window.innerHeight - rect.bottom) < (menuH + 12);
            this.top = openUp ? (rect.top - menuH - 6) : (rect.bottom + 6);
            this.left = Math.max(8, rect.right - 160);
            this.open = true;
        }
     }"
     @keydown.escape.window="open = false"
     @scroll.window="open = false"
     class="inline-block">
    <button type="button"
            x-ref="trigger"
            @click.stop="toggleMenu()"
            class="w-8 h-8 inline-flex items-center justify-center rounded-lg border border-line bg-surface hover:bg-base text-inksub hover:text-ink transition shadow-xs"
            title="Aksi">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor">
            <circle cx="5" cy="12" r="2"/>
            <circle cx="12" cy="12" r="2"/>
            <circle cx="19" cy="12" r="2"/>
        </svg>
    </button>

    <div x-show="open"
         x-cloak
         @click.outside="open = false"
         :style="`position: fixed; top: ${top}px; left: ${left}px;`"
         class="w-40 flex flex-col bg-surface border border-line rounded-xl shadow-xl py-1.5 z-[60] text-left">
        <button type="button"
                @click.stop="open = false; openEditModal('{{ $editType }}', {{ json_encode($editItem) }})"
                class="block w-full text-left px-3.5 py-2 text-[13px] text-ink hover:bg-base transition font-medium">
            Edit
        </button>
        @if(!empty($resetUrl))
        <button type="button"
                @click.stop="open = false; resetPassword('{{ $resetUrl }}', {{ json_encode($resetName ?? '') }})"
                class="block w-full text-left px-3.5 py-2 text-[13px] text-warn hover:bg-warnsoft/40 transition font-medium">
            Reset Pass
        </button>
        @endif
        <button type="button"
                @click.stop="open = false; confirmDelete('{{ $deleteUrl }}', {{ json_encode($deleteName) }})"
                class="block w-full text-left px-3.5 py-2 text-[13px] text-crit hover:bg-critsoft/40 transition font-medium">
            Hapus
        </button>
    </div>
</div>
