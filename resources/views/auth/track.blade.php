@extends('layouts.app')

@section('title', 'Lacak Status Naskah — PT. Nafal Global Nusantara')

@section('content')
<header class="border-b border-line bg-paper">
    <div class="max-w-3xl mx-auto px-4 sm:px-8 h-16 flex items-center justify-between gap-4">
        <a href="{{ route('login') }}" class="flex items-center gap-3">
            <span class="w-9 h-9 rounded-lg bg-forest-800 text-gold-200 font-serif font-bold text-lg flex items-center justify-center">N</span>
            <span class="font-serif font-semibold text-[15px] text-forest-900">Nafal Global Nusantara</span>
        </a>
        <a href="{{ route('login') }}" class="text-[13px] font-semibold text-forest-700 hover:underline">Masuk ke akun</a>
    </div>
</header>

<main class="flex-1 max-w-3xl w-full mx-auto px-4 sm:px-8 py-10 space-y-6">
    <div>
        <h1 class="font-serif text-3xl font-semibold text-forest-900">Lacak status naskah</h1>
        <p class="text-sm text-stone-500 mt-1.5">Masukkan kode pelacakan untuk melihat tahapan penerbitan terkini.</p>
    </div>

    <form method="GET" action="{{ route('tracking.search') }}" class="flex flex-col sm:flex-row gap-2.5">
        <input type="text" name="kode" value="{{ $kode }}" required placeholder="NGN-2026-001"
            class="flex-1 px-4 py-3 bg-white border border-line rounded-lg text-sm font-mono uppercase tabular-nums focus:outline-none focus:ring-2 focus:ring-forest-600/20 focus:border-forest-600">
        <button type="submit" class="bg-forest-800 hover:bg-forest-900 text-white font-semibold px-6 py-3 rounded-lg text-sm transition">
            Lacak
        </button>
    </form>

    @if ($kode !== '')
        @if ($hasil)
            @php
                $totalTahap = max($tahapanList->count(), 1);
                $urutanAktif = $hasil->urutan_tahapan;
                $selesaiSemua = $urutanAktif >= $totalTahap;
                $pct = round(($urutanAktif / $totalTahap) * 100);
            @endphp

            <section class="rounded-2xl bg-forest-900 text-white p-6 sm:p-7">
                <div class="flex flex-wrap items-center gap-2 mb-3">
                    <span class="font-mono tabular-nums text-xs font-semibold bg-white/10 text-gold-200 px-2.5 py-1 rounded-md">{{ $hasil->kode_naskah }}</span>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ !empty($hasil->status_revisi) ? 'bg-rose-500/25 text-rose-200 border border-rose-400/30' : ($selesaiSemua ? 'bg-emerald-400/20 text-emerald-200' : 'bg-gold-400/20 text-gold-200') }}">
                        {{ !empty($hasil->status_revisi) ? 'Perlu Revisi' : ($selesaiSemua ? 'Siap Cetak' : 'Sedang Diproses') }}
                    </span>
                </div>
                <h2 class="font-serif text-2xl font-semibold leading-snug">{{ $hasil->judul_naskah }}</h2>
                <p class="text-sm text-forest-200 mt-1">Penulis: {{ $hasil->nama_penulis }}</p>

                <div class="mt-6">
                    <div class="flex items-end justify-between mb-2">
                        <div>
                            <div class="text-[11px] uppercase tracking-[0.14em] text-forest-200">Tahap saat ini</div>
                            <div class="text-lg font-semibold">{{ $hasil->nama_tahapan }}</div>
                        </div>
                        <div class="text-right">
                            <span class="font-serif text-4xl font-semibold tabular-nums">{{ $pct }}</span><span class="text-lg text-forest-200">%</span>
                        </div>
                    </div>
                    <div class="h-2 rounded-full bg-white/10 overflow-hidden">
                        <div class="h-full rounded-full bg-gold-400" style="width: {{ $pct }}%"></div>
                    </div>
                    <div class="mt-2 text-xs text-forest-200 tabular-nums">Tahap {{ $urutanAktif }} dari {{ $totalTahap }}</div>
                </div>
            </section>

            <section class="rounded-2xl bg-white border border-line p-6">
                <h3 class="text-[11px] font-bold tracking-[0.14em] uppercase text-stone-400 mb-4">Alur tahapan</h3>
                @include('partials.stepper', ['tahapanList' => $tahapanList, 'urutanAktif' => $urutanAktif, 'riwayat' => $riwayat])
            </section>

            <section class="rounded-2xl bg-white border border-line p-6">
                <h3 class="text-[11px] font-bold tracking-[0.14em] uppercase text-stone-400 mb-4">Jejak riwayat</h3>
                <div class="relative pl-5 border-l-2 border-line space-y-5">
                    @foreach ($riwayat as $r)
                        <div class="relative">
                            <span class="absolute -left-[27px] top-1 w-3 h-3 rounded-full {{ $loop->first ? 'bg-forest-700 ring-4 ring-forest-100' : 'bg-stone-300' }}"></span>
                            <div class="text-xs text-stone-400 tabular-nums">{{ $r->created_at?->translatedFormat('d M Y, H:i') }}</div>
                            <div class="text-sm font-semibold text-stone-800 mt-0.5">{{ $r->tahapan->nama_tahapan ?? '-' }}</div>
                            <div class="text-sm text-stone-600">{{ $r->catatan_aktivitas }}</div>
                        </div>
                    @endforeach
                </div>
            </section>

            <p class="text-xs text-stone-500">
                Untuk mengunduh berkas atau melihat catatan redaksi, <a href="{{ route('login') }}" class="text-forest-700 font-semibold hover:underline">masuk ke Portal Penulis</a>.
            </p>
        @else
            <div class="rounded-2xl bg-white border border-line p-10 text-center">
                <div class="font-serif text-xl font-semibold text-forest-900 mb-1">Kode tidak ditemukan</div>
                <p class="text-sm text-stone-500">Tidak ada naskah dengan kode <span class="font-mono font-semibold text-stone-700">{{ $kode }}</span>. Periksa kembali penulisan kodenya.</p>
            </div>
        @endif
    @endif
</main>
@endsection
