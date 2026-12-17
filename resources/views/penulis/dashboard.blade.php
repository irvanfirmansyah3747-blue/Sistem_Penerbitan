@extends('layouts.app')

@section('title', 'Portal Penulis — PT. Nafal Global Nusantara')

@section('content')
<!-- Clean White Topbar -->
<header class="bg-white border-b border-slate-200/80 sticky top-0 z-30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-indigo-600 text-white font-extrabold text-sm flex items-center justify-center shadow-sm shadow-indigo-200">
                N
            </div>
            <div>
                <div class="text-sm font-bold text-slate-900 leading-tight">Nafal Global Nusantara</div>
                <div class="text-[11px] text-slate-500">Portal Pengajuan &amp; Monitoring Penulis</div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <div class="hidden sm:flex items-center gap-2 bg-slate-100 px-3 py-1.5 rounded-full">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                <span class="text-xs font-semibold text-slate-700">{{ $user->nama_lengkap }}</span>
                <span class="text-[11px] text-slate-400">({{ $user->no_hp }})</span>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-xs font-semibold text-slate-600 hover:text-slate-900 bg-slate-100 hover:bg-slate-200/70 px-3.5 py-1.5 rounded-xl transition">
                    Keluar
                </button>
            </form>
        </div>
    </div>
</header>

<main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 py-7 space-y-6">
    <!-- Greeting & Primary Action Bar -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Pantau Progres Naskah Buku</h1>
            <p class="text-xs text-slate-500 mt-0.5">Pilih judul naskah Anda untuk melihat tahapan pengerjaan, catatan redaksi, dan arsip dokumen.</p>
        </div>
        <button type="button" onclick="document.getElementById('modal-ajukan').classList.remove('hidden')"
            class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold px-4 py-2.5 rounded-xl shadow-sm shadow-indigo-200 transition">
            <span class="text-base leading-none font-bold">+</span>
            <span>Ajukan Naskah Baru</span>
        </button>
    </div>

    @php $totalTahap = max($tahapanList->count(), 1); @endphp

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Kolom Kiri: Daftar Naskah Penulis -->
        <aside class="lg:col-span-4 xl:col-span-3 bg-white border border-slate-200/80 rounded-2xl p-4 shadow-sm">
            <div class="flex items-center justify-between px-1 mb-3">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400">Naskah Saya</h2>
                <span class="text-xs font-bold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-full">{{ $daftarMonitoring->count() }}</span>
            </div>

            <div class="space-y-2.5">
                @forelse ($daftarMonitoring as $item)
                    @php
                        $isActive = $selectedNaskah && $selectedNaskah->id_naskah === $item->id_naskah;
                        $pct = round(($item->urutan_tahapan / $totalTahap) * 100);
                        $isDone = $item->urutan_tahapan >= $totalTahap;
                    @endphp
                    <a href="{{ route('penulis.dashboard', ['naskah' => $item->id_naskah]) }}"
                        class="block rounded-xl p-3.5 border transition {{ $isActive ? 'border-indigo-600 bg-indigo-50/50 ring-2 ring-indigo-600/10' : 'border-slate-200/80 hover:border-slate-300 bg-white' }}">
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <span class="font-mono text-[11px] font-bold {{ $isActive ? 'text-indigo-700' : 'text-slate-500' }}">
                                {{ $item->kode_naskah }}
                            </span>
                            <span class="text-[11px] font-semibold {{ $isDone ? 'text-emerald-600' : 'text-slate-500' }}">
                                {{ $item->urutan_tahapan }}/{{ $totalTahap }}
                            </span>
                        </div>
                        <div class="text-xs font-bold text-slate-900 leading-snug line-clamp-2 mb-2.5">
                            {{ $item->judul_naskah }}
                        </div>
                        <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden mb-2">
                            <div class="h-full rounded-full {{ $isDone ? 'bg-emerald-500' : 'bg-indigo-600' }}" style="width: {{ $pct }}%"></div>
                        </div>
                        <div class="text-[11px] font-medium {{ $isDone ? 'text-emerald-700' : 'text-indigo-700' }}">
                            {{ $item->nama_tahapan }}
                        </div>
                    </a>
                @empty
                    <div class="text-center py-8 px-3">
                        <p class="text-xs text-slate-500 mb-3">Anda belum mengajukan naskah buku.</p>
                        <button type="button" onclick="document.getElementById('modal-ajukan').classList.remove('hidden')"
                            class="text-xs font-semibold text-indigo-600 hover:underline">
                            + Ajukan naskah pertama Anda
                        </button>
                    </div>
                @endforelse
            </div>
        </aside>

        <!-- Kolom Kanan: Detail Progres, Berkas, & Riwayat -->
        <section class="lg:col-span-8 xl:col-span-9 space-y-5">
            @if ($selectedNaskah)
                @php
                    $urutanAktif = $selectedNaskah->tahapan->urutan;
                    $selesaiSemua = $urutanAktif >= $totalTahap;
                @endphp

                <!-- Blok 1: Identitas Naskah & Alur Tahapan -->
                <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-4 pb-5 border-b border-slate-100">
                        <div>
                            <div class="flex items-center gap-2 mb-1.5">
                                <span class="font-mono text-xs font-bold text-indigo-700 bg-indigo-50 px-2.5 py-0.5 rounded-md">
                                    {{ $selectedNaskah->kode_naskah }}
                                </span>
                                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full {{ $selesaiSemua ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ $selesaiSemua ? 'Selesai Pra-Cetak' : 'Sedang Diproses' }}
                                </span>
                            </div>
                            <h2 class="text-lg font-bold text-slate-900 leading-snug">{{ $selectedNaskah->judul_naskah }}</h2>
                        </div>
                        <div class="text-xs text-slate-500 sm:text-right space-y-0.5">
                            <div>Diajukan: <span class="font-semibold text-slate-700">{{ $selectedNaskah->created_at?->format('d M Y') }}</span></div>
                            <div>Pembaruan: <span class="font-semibold text-slate-700">{{ $selectedNaskah->updated_at?->format('d M Y, H:i') }}</span></div>
                        </div>
                    </div>

                    <!-- Connected Dynamic Stepper -->
                    <div class="py-6 overflow-x-auto">
                        <div class="min-w-[640px] grid grid-flow-col auto-cols-[minmax(78px,1fr)] gap-2 relative">
                            @foreach ($tahapanList as $t)
                                @php
                                    $done = $t->urutan < $urutanAktif;
                                    $current = $t->urutan === $urutanAktif;
                                @endphp
                                <div class="flex flex-col items-center text-center relative">
                                    <!-- Garis penghubung ke langkah berikutnya -->
                                    @if (!$loop->last)
                                        <div class="absolute top-4 left-1/2 w-full h-0.5 {{ $done ? 'bg-emerald-500' : 'bg-slate-200' }}"></div>
                                    @endif

                                    <!-- Lingkaran Nomor / Ceklis -->
                                    <div class="relative z-10 w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold transition
                                        {{ $done ? 'bg-emerald-500 text-white' : ($current ? 'bg-indigo-600 text-white ring-4 ring-indigo-100' : 'bg-slate-100 text-slate-400 border border-slate-200') }}">
                                        {{ $done ? '✓' : $t->urutan }}
                                    </div>

                                    <!-- Nama Tahap -->
                                    <div class="mt-2 text-[11px] leading-tight px-1 {{ $current ? 'font-bold text-indigo-700' : ($done ? 'font-semibold text-slate-700' : 'font-medium text-slate-400') }}">
                                        {{ $t->nama_tahapan }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Kotak Status Aktif & Catatan Penerbit -->
                    <div class="grid grid-cols-1 {{ $selectedNaskah->catatan_penerbit ? 'md:grid-cols-2' : '' }} gap-3 pt-2">
                        <div class="bg-slate-50 border border-slate-200/80 rounded-xl p-4">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">
                                Status Tahap {{ $urutanAktif }} ({{ $selectedNaskah->tahapan->nama_tahapan }})
                            </div>
                            <div class="text-xs font-semibold text-slate-800 leading-relaxed">
                                {{ $selectedNaskah->tahapan->keterangan_status }}
                            </div>
                        </div>

                        @if ($selectedNaskah->catatan_penerbit)
                            <div class="bg-amber-50/70 border border-amber-200/80 rounded-xl p-4">
                                <div class="text-[11px] font-bold uppercase tracking-wider text-amber-700 mb-1">
                                    Catatan dari Tim Penerbit
                                </div>
                                <div class="text-xs font-medium text-amber-950 leading-relaxed">
                                    {{ $selectedNaskah->catatan_penerbit }}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Blok 2: Arsip Dokumen & Riwayat Aktivitas -->
                <div class="grid grid-cols-1 md:grid-cols-12 gap-5">
                    <!-- Arsip Dokumen (7 kolom) -->
                    <div class="md:col-span-7 bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">Dokumen &amp; Berkas Naskah</h3>
                                <p class="text-[11px] text-slate-500">Seluruh berkas pengajuan awal dan hasil kerja tiap tahap</p>
                            </div>
                            <span class="text-xs font-bold text-slate-600 bg-slate-100 px-2.5 py-0.5 rounded-full">
                                {{ $selectedNaskah->berkas->count() }} file
                            </span>
                        </div>

                        <div class="space-y-2.5">
                            @forelse ($selectedNaskah->berkas as $b)
                                <div class="flex items-center justify-between gap-3 p-3 rounded-xl border border-slate-200/70 hover:border-slate-300 bg-slate-50/50 transition">
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-bold text-slate-800">{{ $b->label_jenis }}</span>
                                            <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full {{ $b->isBerkasPenulis() ? 'bg-slate-200/70 text-slate-600' : 'bg-indigo-50 text-indigo-700' }}">
                                                {{ $b->isBerkasPenulis() ? 'Dokumen Anda' : 'Hasil Penerbit' }}
                                            </span>
                                        </div>
                                        <div class="text-[11px] text-slate-500 truncate mt-0.5">
                                            {{ $b->nama_file_asli }} &bull; {{ $b->created_at?->format('d M Y') }}
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-1.5 shrink-0">
                                        <a href="{{ route('berkas.download', $b->id_berkas_naskah) }}"
                                            class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 bg-white border border-slate-200 hover:border-indigo-300 px-3 py-1.5 rounded-lg transition">
                                            Unduh
                                        </a>
                                        @if ($b->uploaded_by === $user->id_users)
                                            <form method="POST" action="{{ route('berkas.destroy', $b->id_berkas_naskah) }}"
                                                onsubmit="return confirm('Hapus berkas {{ $b->nama_file_asli }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Hapus berkas"
                                                    class="text-xs font-semibold text-rose-600 hover:bg-rose-50 px-2 py-1.5 rounded-lg transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-8 text-xs text-slate-400 border border-dashed border-slate-200 rounded-xl">
                                    Belum ada dokumen yang diunggah pada naskah ini.
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Riwayat Aktivitas (5 kolom) -->
                    <div class="md:col-span-5 bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm">
                        <div class="mb-4">
                            <h3 class="text-sm font-bold text-slate-900">Jejak Riwayat Penerbitan</h3>
                            <p class="text-[11px] text-slate-500">Catatan waktu perpindahan tahapan naskah</p>
                        </div>

                        <div class="relative pl-4 border-l-2 border-slate-200 space-y-4">
                            @foreach ($selectedNaskah->riwayat as $r)
                                <div class="relative">
                                    <span class="absolute -left-[21px] top-1 w-2.5 h-2.5 rounded-full {{ $loop->first ? 'bg-indigo-600 ring-4 ring-indigo-100' : 'bg-slate-300' }}"></span>
                                    <div class="text-[11px] font-medium text-slate-400">
                                        {{ $r->created_at?->format('d M Y, H:i') }}
                                    </div>
                                    <div class="text-xs font-bold text-slate-800 mt-0.5">
                                        {{ $r->tahapan->nama_tahapan ?? '-' }}
                                    </div>
                                    <div class="text-xs text-slate-600 leading-relaxed mt-0.5">
                                        {{ $r->catatan_aktivitas }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-white border border-slate-200/80 rounded-2xl p-12 text-center shadow-sm">
                    <h3 class="text-base font-bold text-slate-800 mb-1">Belum Ada Naskah Dipilih</h3>
                    <p class="text-xs text-slate-500 mb-4">Klik tombol Ajukan Naskah Baru di kanan atas untuk memulai pengajuan penerbitan buku.</p>
                    <button type="button" onclick="document.getElementById('modal-ajukan').classList.remove('hidden')"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold px-4 py-2.5 rounded-xl">
                        + Ajukan Naskah Baru
                    </button>
                </div>
            @endif
        </section>
    </div>
</main>

<!-- Modal Ajukan Naskah Baru -->
<div id="modal-ajukan" class="{{ $errors->any() ? '' : 'hidden' }} fixed inset-0 bg-slate-900/50 backdrop-blur-[1px] z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg max-h-[90vh] flex flex-col overflow-hidden border border-slate-200">
        <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center shrink-0">
            <div>
                <h2 class="text-base font-bold text-slate-900">Ajukan Naskah Buku Baru</h2>
                <p class="text-xs text-slate-500">Isi judul buku dan lampirkan 3 dokumen persyaratan awal</p>
            </div>
            <button type="button" onclick="document.getElementById('modal-ajukan').classList.add('hidden')"
                class="text-xs font-semibold text-slate-500 hover:text-slate-800 bg-slate-100 hover:bg-slate-200 px-3 py-1.5 rounded-lg">
                Tutup
            </button>
        </div>

        <div class="p-6 overflow-y-auto">
            @if ($errors->any())
                <div class="mb-4 bg-rose-50 border border-rose-200 text-rose-700 px-3.5 py-2.5 rounded-xl text-xs font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('penulis.naskah.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Judul Buku / Naskah</label>
                    <input type="text" name="judul_naskah" value="{{ old('judul_naskah') }}" required
                        placeholder="Masukkan judul lengkap naskah buku..."
                        class="w-full px-3.5 py-2.5 bg-slate-50 focus:bg-white border border-slate-200 rounded-xl text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                </div>

                <div class="space-y-3 pt-1">
                    <div class="p-3 bg-slate-50 border border-slate-200/80 rounded-xl">
                        <label class="block text-xs font-semibold text-slate-800 mb-1">1. Dokumen Naskah Mentah</label>
                        <p class="text-[11px] text-slate-500 mb-2">Format .doc, .docx, atau .pdf (maks. 20 MB)</p>
                        <input type="file" name="naskah_awal" required class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    </div>

                    <div class="p-3 bg-slate-50 border border-slate-200/80 rounded-xl">
                        <div class="flex items-center justify-between gap-2 mb-1">
                            <label class="block text-xs font-semibold text-slate-800">2. Surat Pernyataan Keaslian Karya</label>
                            <a href="{{ route('template.surat-keaslian') }}" class="text-[11px] font-semibold text-indigo-600 hover:underline">
                                Unduh Template Surat
                            </a>
                        </div>
                        <p class="text-[11px] text-slate-500 mb-2">Unduh template di kanan atas, isi &amp; tanda tangani, lalu unggah kembali</p>
                        <input type="file" name="surat_keaslian" required class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    </div>

                    <div class="p-3 bg-slate-50 border border-slate-200/80 rounded-xl">
                        <label class="block text-xs font-semibold text-slate-800 mb-1">3. Dokumen Profil / Biografi Penulis</label>
                        <p class="text-[11px] text-slate-500 mb-2">Biodata penulis untuk administrasi buku &amp; pengajuan ISBN</p>
                        <input type="file" name="biografi_penulis" required class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    </div>
                </div>

                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('modal-ajukan').classList.add('hidden')"
                        class="px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">
                        Batal
                    </button>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-5 py-2.5 rounded-xl text-xs shadow-sm shadow-indigo-200 transition">
                        Kirim Pengajuan Naskah
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
