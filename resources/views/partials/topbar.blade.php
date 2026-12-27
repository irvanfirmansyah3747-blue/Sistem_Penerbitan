@php
    $u = Auth::user();
    $active = $active ?? null;
    $tabBase = 'px-3.5 py-1.5 rounded-md text-[13px] font-semibold transition';
@endphp
<header class="sticky top-0 z-30 bg-paper border-b border-line">
    <div class="max-w-[1480px] mx-auto px-4 sm:px-8 h-16 flex items-center justify-between gap-4">
        <div class="flex items-center gap-4 sm:gap-8 min-w-0">
            <a href="{{ url('/') }}" class="flex items-center gap-3 shrink-0">
                <span class="w-9 h-9 rounded-lg bg-forest-800 text-gold-200 font-serif font-bold text-lg flex items-center justify-center">N</span>
                <span class="leading-tight hidden sm:block">
                    <span class="block font-serif font-semibold text-[15px] text-forest-900">Nafal Global Nusantara</span>
                    <span class="block text-[11px] text-stone-500">{{ $sub ?? '' }}</span>
                </span>
            </a>

            @if ($u && $u->isPenerbit())
                <nav class="flex items-center gap-1 bg-sand rounded-lg p-1">
                    <a href="{{ route('penerbit.kanban') }}"
                        class="{{ $tabBase }} {{ $active === 'kanban' ? 'bg-white text-forest-800 shadow-sm' : 'text-stone-600 hover:text-forest-800' }}">
                        Papan Kanban
                    </a>
                    <a href="{{ route('penerbit.tahapan.index') }}"
                        class="{{ $tabBase }} {{ $active === 'tahapan' ? 'bg-white text-forest-800 shadow-sm' : 'text-stone-600 hover:text-forest-800' }}">
                        Tahapan
                    </a>
                </nav>
            @endif
        </div>

        @if ($u)
            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                <div class="hidden md:block text-right leading-tight">
                    <div class="text-[13px] font-semibold text-stone-800">{{ $u->nama_lengkap }}</div>
                    <div class="text-[11px] text-stone-500">{{ $u->isPenerbit() ? 'Tim Penerbit' : 'Penulis' }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-[13px] font-semibold text-stone-600 hover:text-forest-800 border border-line hover:border-forest-300 bg-white px-3.5 py-1.5 rounded-lg transition">
                        Keluar
                    </button>
                </form>
            </div>
        @endif
    </div>
</header>
