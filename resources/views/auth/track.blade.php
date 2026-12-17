@extends('layouts.app')

@section('title', 'Lacak Status Naskah — PT. Nafal Global Nusantara')

@section('content')
<header class="bg-white border-b border-slate-200/80 sticky top-0 z-30">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-indigo-600 text-white font-extrabold text-sm flex items-center justify-center shadow-sm shadow-indigo-200">
                N
            </div>
            <div>
                <div class="text-sm font-bold text-slate-900 leading-tight">Nafal Global Nusantara</div>
                <div class="text-[11px] text-slate-500">Pelacakan Cepat Status Penerbitan Naskah</div>
            </div>
        </div>
        <a href="{{ route('login') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 bg-indigo-50 hover:bg-indigo-100 px-3.5 py-2 rounded-xl transition">
            &larr; Halaman Masuk
        </a>
    </div>
</header>

<main class="flex-1 max-w-4xl w-full mx-auto px-4 sm:px-6 py-7 space-y-6">
    <!-- Search Box -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm">
        <form method="GET" action="{{ route('tracking.search') }}" class="flex flex-col sm:flex-row gap-2.5">
            <input type="text" name="kode" value="{{ $kode }}" required placeholder="Masukkan kode naskah (contoh: NGN-2026-001)..."
                class="flex-1 px-3.5 py-2.5 bg-slate-50 focus:bg-white border border-slate-200 rounded-xl text-xs font-mono uppercase focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-5 py-2.5 rounded-xl text-xs shadow-sm transition">
                Lacak Naskah
            </button>
        </form>
    </div>

    @if ($kode !== '')
        @if ($hasil)
            @php
                $totalTahap = max($tahapanList->count(), 1);
                $urutanAktif = $hasil->urutan_tahapan;
                $selesaiSemua = $urutanAktif >= $totalTahap;
            @endphp
            <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm space-y-5">
                <div class="flex flex-wrap items-start justify-between gap-3 pb-4 border-b border-slate-100">
                    <div>
                        <div class="flex items-center gap-2 mb-1.5">
                            <span class="font-mono text-xs font-bold text-indigo-700 bg-indigo-50 px-2.5 py-0.5 rounded-md">
                                {{ $hasil->kode_naskah }}
                            </span>
                            <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full {{ $selesaiSemua ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                {{ $selesaiSemua ? 'Selesai Pra-Cetak' : 'Sedang Diproses' }}
                            </span>
                        </div>
                        <h1 class="text-lg font-bold text-slate-900 leading-snug">{{ $hasil->judul_naskah }}</h1>
                        <p class="text-xs text-slate-500 mt-0.5">Penulis: <strong class="text-slate-700">{{ $hasil->nama_penulis }}</strong></p>
                    </div>
                    <div class="text-xs text-slate-500">
                        Tahap <strong class="text-slate-800">{{ $urutanAktif }}</strong> dari {{ $totalTahap }}
                    </div>
                </div>

                <!-- Connected Dynamic Stepper -->
                <div class="py-3 overflow-x-auto">
                    <div class="min-w-[620px] grid grid-flow-col auto-cols-[minmax(76px,1fr)] gap-2 relative">
                        @foreach ($tahapanList as $t)
                            @php
                                $done = $t->urutan < $urutanAktif;
                                $current = $t->urutan === $urutanAktif;
                            @endphp
                            <div class="flex flex-col items-center text-center relative">
                                @if (!$loop->last)
                                    <div class="absolute top-4 left-1/2 w-full h-0.5 {{ $done ? 'bg-emerald-500' : 'bg-slate-200' }}"></div>
                                @endif
                                <div class="relative z-10 w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold
                                    {{ $done ? 'bg-emerald-500 text-white' : ($current ? 'bg-indigo-600 text-white ring-4 ring-indigo-100' : 'bg-slate-100 text-slate-400 border border-slate-200') }}">
                                    {{ $done ? '✓' : $t->urutan }}
                                </div>
                                <div class="mt-2 text-[11px] leading-tight px-1 {{ $current ? 'font-bold text-indigo-700' : ($done ? 'font-semibold text-slate-700' : 'font-medium text-slate-400') }}">
                                    {{ $t->nama_tahapan }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-slate-50 border border-slate-200/80 rounded-xl p-4">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">
                        Status Saat Ini ({{ $hasil->nama_tahapan }})
                    </div>
                    <div class="text-xs font-semibold text-slate-800">{{ $hasil->keterangan_status }}</div>
                </div>

                <!-- Riwayat -->
                <div class="pt-2">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Jejak Riwayat Tahapan</h2>
                    <div class="relative pl-4 border-l-2 border-slate-200 space-y-3.5">
                        @foreach ($riwayat as $r)
                            <div class="relative">
                                <span class="absolute -left-[21px] top-1 w-2.5 h-2.5 rounded-full {{ $loop->first ? 'bg-indigo-600 ring-4 ring-indigo-100' : 'bg-slate-300' }}"></span>
                                <div class="text-[11px] text-slate-400">{{ $r->created_at?->format('d M Y, H:i') }}</div>
                                <div class="text-xs font-bold text-slate-800">{{ $r->tahapan->nama_tahapan ?? '-' }}</div>
                                <div class="text-xs text-slate-600">{{ $r->catatan_aktivitas }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 text-[11px] text-slate-500">
                    Untuk mengunduh berkas naskah atau melihat catatan detail redaksi, silakan <a href="{{ route('login') }}" class="text-indigo-600 font-semibold hover:underline">masuk ke Portal Penulis</a>.
                </div>
            </div>
        @else
            <div class="bg-white border border-slate-200/80 rounded-2xl p-8 text-center shadow-sm">
                <div class="text-sm font-bold text-slate-800 mb-1">Kode Naskah Tidak Ditemukan</div>
                <p class="text-xs text-slate-500">Tidak ada naskah dengan kode <strong class="font-mono text-slate-700">{{ $kode }}</strong>. Pastikan penulisan kode sudah benar.</p>
            </div>
        @endif
    @endif
</main>
@endsection
