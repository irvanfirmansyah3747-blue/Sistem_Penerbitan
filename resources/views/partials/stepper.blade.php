{{--
    Alur tahapan ringkas (portrait):
    tahap selesai dilipat, tahap aktif dibuka penuh, tahap berikutnya ditampilkan ringkas.
    Variabel: $tahapanList, $urutanAktif, $riwayat (koleksi RiwayatTahapan)
--}}
@php
    $byTahap = $riwayat->keyBy('tahapan_id');
    $selesai = $tahapanList->filter(fn ($t) => $t->urutan < $urutanAktif)->values();
    $aktif = $tahapanList->firstWhere('urutan', $urutanAktif);
    $berikut = $tahapanList->filter(fn ($t) => $t->urutan > $urutanAktif)->values();
    $tglTahap = fn ($t) => optional(optional($byTahap->get($t->id_tahapan))->created_at)->translatedFormat('d M Y, H:i');
@endphp

<div class="space-y-3">
    @if ($selesai->isNotEmpty())
        <details class="group rounded-xl border border-line bg-white">
            <summary class="cursor-pointer list-none flex items-center justify-between gap-3 px-4 py-3">
                <span class="flex items-center gap-2.5 min-w-0">
                    <span class="w-6 h-6 rounded-full bg-forest-700 text-white text-xs font-bold flex items-center justify-center shrink-0">✓</span>
                    <span class="text-sm font-semibold text-stone-800 tabular-nums">{{ $selesai->count() }} tahap selesai</span>
                    <span class="text-xs text-stone-400 truncate hidden sm:inline">
                        {{ $selesai->first()->nama_tahapan }}{{ $selesai->count() > 1 ? ' → ' . $selesai->last()->nama_tahapan : '' }}
                    </span>
                </span>
                <svg class="w-4 h-4 text-stone-400 shrink-0 transition group-open:rotate-180" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 8l5 5 5-5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </summary>
            <ol class="px-4 pb-4 pt-3 space-y-2.5 border-t border-line">
                @foreach ($selesai as $t)
                    <li class="flex items-center justify-between gap-3 text-sm">
                        <span class="flex items-center gap-2.5 text-stone-700">
                            <span class="w-5 h-5 rounded-full bg-forest-100 text-forest-700 text-[10px] font-bold flex items-center justify-center">✓</span>
                            {{ $t->urutan }}. {{ $t->nama_tahapan }}
                        </span>
                        <span class="text-xs text-stone-400 tabular-nums">{{ $tglTahap($t) }}</span>
                    </li>
                @endforeach
            </ol>
        </details>
    @endif

    @if ($aktif)
        <div class="rounded-xl border-2 border-forest-700 bg-forest-50/70 p-5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-full bg-forest-800 text-white font-bold text-sm flex items-center justify-center tabular-nums">{{ $aktif->urutan }}</span>
                    <div class="leading-tight">
                        <div class="text-[11px] font-bold uppercase tracking-[0.14em] text-forest-700">Tahap aktif</div>
                        <div class="text-base font-semibold text-forest-900">{{ $aktif->nama_tahapan }}</div>
                    </div>
                </div>
                @if ($tglTahap($aktif))
                    <span class="text-xs text-stone-500 tabular-nums">Sejak {{ $tglTahap($aktif) }}</span>
                @endif
            </div>
            <p class="text-sm text-stone-700 mt-3 leading-relaxed">{{ $aktif->keterangan_status }}</p>
            <div class="mt-4 pt-3 border-t border-forest-200/70 text-xs text-stone-600">
                @if ($berikut->isNotEmpty())
                    Berikutnya: <strong class="text-forest-800">{{ $berikut->first()->urutan }}. {{ $berikut->first()->nama_tahapan }}</strong>
                @else
                    Seluruh tahapan pra-cetak selesai. Naskah siap dikirim ke Penerbit Pusat.
                @endif
            </div>
        </div>
    @endif

    @if ($berikut->isNotEmpty())
        <ol class="rounded-xl border border-dashed border-stone-300 px-4 py-3 space-y-2">
            @foreach ($berikut as $t)
                <li class="flex items-center gap-3 text-sm {{ $loop->first ? 'text-stone-700 font-medium' : 'text-stone-400' }}">
                    <span class="w-5 h-5 rounded-full border {{ $loop->first ? 'border-stone-400' : 'border-stone-300' }} text-[10px] flex items-center justify-center tabular-nums">{{ $t->urutan }}</span>
                    {{ $t->nama_tahapan }}
                </li>
            @endforeach
        </ol>
    @endif
</div>
