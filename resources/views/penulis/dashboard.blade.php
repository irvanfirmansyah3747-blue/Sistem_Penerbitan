@extends('layouts.app')

@section('title', 'Portal Penulis — PT. Nafal Global Nusantara')

@section('content')
@include('partials.topbar', ['sub' => 'Portal Penulis'])

@php $totalTahap = max($tahapanList->count(), 1); @endphp

<main class="flex-1 max-w-[1280px] w-full mx-auto px-4 sm:px-8 py-8 sm:py-10">
    <!-- Sapaan & aksi utama -->
    <div class="flex flex-wrap items-end justify-between gap-5 mb-9">
        <div>
            <p class="text-xs font-semibold tracking-[0.16em] uppercase text-gold-600 mb-2">Portal Penulis</p>
            <h1 class="font-serif text-3xl sm:text-[36px] leading-tight font-semibold text-forest-900">
                Halo, {{ Str::before($user->nama_lengkap, ',') }}
            </h1>
            <p class="text-sm text-stone-500 mt-2">Pantau tahapan penerbitan naskah Anda secara langsung.</p>
        </div>
        <button type="button" onclick="document.getElementById('modal-ajukan').classList.remove('hidden')"
            class="inline-flex items-center gap-2 bg-forest-800 hover:bg-forest-900 text-white text-sm font-semibold pl-4 pr-5 py-3 rounded-lg shadow-sm transition">
            <span class="text-lg leading-none">+</span> Ajukan Naskah Baru
        </button>
    </div>

    <div class="grid lg:grid-cols-[320px_1fr] gap-8 items-start">
        <!-- Daftar naskah -->
        <aside class="lg:sticky lg:top-24">
            <div class="flex items-center justify-between mb-3 px-1">
                <h2 class="text-[11px] font-bold tracking-[0.16em] uppercase text-stone-400">Naskah Saya</h2>
                <span class="text-xs font-semibold text-stone-400 tabular-nums">{{ $daftarMonitoring->count() }}</span>
            </div>

            <div class="space-y-2.5">
                @forelse ($daftarMonitoring as $item)
                    @php
                        $isActive = $selectedNaskah && $selectedNaskah->id_naskah === $item->id_naskah;
                        $pct = round(($item->urutan_tahapan / $totalTahap) * 100);
                        $isDone = $item->urutan_tahapan >= $totalTahap;
                    @endphp
                    <a href="{{ route('penulis.dashboard', ['naskah' => $item->id_naskah]) }}"
                        class="block rounded-xl p-4 border transition
                            {{ $isActive ? 'bg-white border-forest-700 shadow-[0_0_0_3px_rgba(45,102,72,0.10)]' : 'bg-white/60 border-line hover:bg-white hover:border-forest-300' }}">
                        <div class="font-mono text-[11px] tabular-nums font-semibold {{ $isActive ? 'text-forest-700' : 'text-stone-400' }}">
                            {{ $item->kode_naskah }}
                        </div>
                        <div class="text-sm font-semibold text-stone-900 leading-snug mt-1 line-clamp-2">
                            {{ $item->judul_naskah }}
                        </div>
                        <div class="h-1.5 rounded-full bg-stone-200/70 overflow-hidden mt-3.5">
                            <div class="h-full rounded-full {{ $isDone ? 'bg-forest-600' : 'bg-gold-400' }}" style="width: {{ $pct }}%"></div>
                        </div>
                        <div class="flex items-center justify-between mt-2 text-xs">
                            <span class="font-medium {{ $isDone ? 'text-forest-700' : 'text-stone-600' }}">{{ $item->nama_tahapan }}@if ($item->status_revisi) <span class="ml-1 text-[10px] font-bold text-rose-700 bg-rose-50 border border-rose-200 px-1.5 py-0.5 rounded">Revisi</span>@endif</span>
                            <span class="text-stone-400 tabular-nums">{{ $item->urutan_tahapan }}/{{ $totalTahap }}</span>
                        </div>
                    </a>
                @empty
                    <div class="rounded-xl border border-dashed border-stone-300 p-6 text-center">
                        <p class="text-sm text-stone-500 mb-3">Belum ada naskah yang diajukan.</p>
                        <button type="button" onclick="document.getElementById('modal-ajukan').classList.remove('hidden')"
                            class="text-sm font-semibold text-forest-700 hover:underline">Ajukan naskah pertama</button>
                    </div>
                @endforelse
            </div>
        </aside>

        <!-- Detail naskah -->
        <section class="min-w-0 space-y-6">
            @if ($selectedNaskah)
                @php
                    $urutanAktif = $selectedNaskah->tahapan->urutan;
                    $selesaiSemua = $urutanAktif >= $totalTahap;
                    $pctAktif = round(($urutanAktif / $totalTahap) * 100);
                @endphp

                <!-- Ringkasan -->
                <div class="rounded-2xl bg-forest-900 text-white p-6 sm:p-8">
                    <div class="flex flex-wrap items-center gap-2 mb-3.5">
                        <span class="font-mono tabular-nums text-xs font-semibold bg-white/10 text-gold-200 px-2.5 py-1 rounded-md">{{ $selectedNaskah->kode_naskah }}</span>
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $selectedNaskah->sedangRevisi() ? 'bg-rose-500/25 text-rose-200 border border-rose-400/30' : ($selesaiSemua ? 'bg-emerald-400/20 text-emerald-200' : 'bg-gold-400/20 text-gold-200') }}">
                            {{ $selectedNaskah->sedangRevisi() ? 'Perlu Revisi' : ($selesaiSemua ? 'Siap Cetak' : 'Sedang Diproses') }}
                        </span>
                    </div>
                    <h2 class="font-serif text-2xl sm:text-[28px] leading-snug font-semibold">{{ $selectedNaskah->judul_naskah }}</h2>

                    <div class="mt-8">
                        <div class="flex items-end justify-between gap-4 mb-2.5">
                            <div>
                                <div class="text-[11px] uppercase tracking-[0.16em] text-forest-200">Tahap saat ini</div>
                                <div class="text-xl font-semibold mt-0.5">{{ $selectedNaskah->tahapan->nama_tahapan }}</div>
                            </div>
                            <div class="text-right leading-none">
                                <span class="font-serif text-5xl font-semibold tabular-nums">{{ $pctAktif }}</span><span class="text-xl text-forest-200">%</span>
                            </div>
                        </div>
                        <div class="h-2 rounded-full bg-white/10 overflow-hidden">
                            <div class="h-full rounded-full bg-gold-400" style="width: {{ $pctAktif }}%"></div>
                        </div>
                        <div class="mt-2 text-xs text-forest-200 tabular-nums">Tahap {{ $urutanAktif }} dari {{ $totalTahap }}</div>
                    </div>

                    <dl class="mt-7 pt-6 border-t border-white/10 grid grid-cols-3 gap-4 text-sm">
                        <div>
                            <dt class="text-[11px] uppercase tracking-[0.14em] text-forest-300">Diajukan</dt>
                            <dd class="font-semibold mt-1 tabular-nums">{{ $selectedNaskah->created_at?->translatedFormat('d M Y') }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] uppercase tracking-[0.14em] text-forest-300">Pembaruan</dt>
                            <dd class="font-semibold mt-1 tabular-nums">{{ $selectedNaskah->updated_at?->translatedFormat('d M Y') }}</dd>
                        </div>
                        <div>
                            <dt class="text-[11px] uppercase tracking-[0.14em] text-forest-300">Dokumen</dt>
                            <dd class="font-semibold mt-1 tabular-nums">{{ $selectedNaskah->berkas->count() }} berkas</dd>
                        </div>
                    </dl>
                </div>

                <!-- Catatan penerbit -->
                @if ($selectedNaskah->catatan_penerbit)
                    <div class="rounded-xl bg-gold-50 border border-gold-200 px-5 py-4 flex gap-4">
                        <div class="w-1 rounded-full bg-gold-400 shrink-0"></div>
                        <div>
                            <div class="text-[11px] font-bold uppercase tracking-[0.14em] text-gold-600 mb-1">Catatan dari Tim Penerbit</div>
                            <p class="text-sm text-stone-800 leading-relaxed">{{ $selectedNaskah->catatan_penerbit }}</p>
                        </div>
                    </div>
                @endif

                <!-- Revisi: penulis kirim berkas perbaikan -->
                @if ($selectedNaskah->sedangRevisi())
                    <div class="rounded-xl bg-rose-50/80 border-2 border-rose-400 p-5 sm:p-6 shadow-sm">
                        <div class="flex flex-wrap items-center gap-2 mb-2">
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-[0.14em] text-rose-700">
                                <span class="w-2 h-2 rounded-full bg-rose-600"></span>
                                Revisi diminta
                            </span>
                            @if ($selectedNaskah->status_revisi === 'dikirim')
                                <span class="text-[11px] font-bold text-forest-800 bg-forest-100 border border-forest-300 px-2 py-0.5 rounded-full">Berkas sudah terkirim</span>
                            @endif
                        </div>
                        <div class="rounded-lg bg-white border border-rose-200 px-3.5 py-2.5">
                            <p class="text-sm font-medium text-rose-950 leading-relaxed">{{ $selectedNaskah->catatan_revisi }}</p>
                        </div>
                        <p class="text-xs text-rose-700/80 mt-2">Naskah ditahan di tahap {{ $selectedNaskah->tahapan->nama_tahapan }} sampai revisi selesai. Progres tidak mundur.</p>

                        <form method="POST" action="{{ route('penulis.naskah.revisi', $selectedNaskah->id_naskah) }}" enctype="multipart/form-data" class="mt-4 space-y-3">
                            @csrf
                            <div>
                                <label class="block text-xs font-semibold text-rose-900 mb-1">
                                    {{ $selectedNaskah->status_revisi === 'dikirim' ? 'Kirim ulang berkas revisi' : 'Berkas revisi' }}
                                </label>
                                <input type="file" name="file_revisi" required class="w-full text-xs text-stone-700 file:mr-3 file:py-2 file:px-3.5 file:rounded-md file:border file:border-rose-200 file:text-xs file:font-semibold file:bg-white file:text-rose-800 hover:file:bg-rose-100">
                                <p class="text-[11px] text-rose-700/70 mt-1">Format .doc, .docx, atau .pdf. Maksimal 20 MB.</p>
                            </div>
                            <input type="text" name="catatan_penulis" maxlength="500" placeholder="Catatan singkat (opsional)"
                                class="w-full px-3 py-2 bg-white border border-rose-200 rounded-lg text-[13px] focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500">
                            <button type="submit" class="bg-rose-700 hover:bg-rose-800 text-white font-semibold px-5 py-2.5 rounded-lg text-[13px] shadow-sm transition">Kirim revisi</button>
                        </form>
                    </div>
                @endif

                <!-- Alur tahapan -->
                <div class="rounded-2xl bg-white border border-line p-5 sm:p-6">
                    <h3 class="text-[11px] font-bold tracking-[0.16em] uppercase text-stone-400 mb-4">Alur tahapan penerbitan</h3>
                    @include('partials.stepper', [
                        'tahapanList' => $tahapanList,
                        'urutanAktif' => $urutanAktif,
                        'riwayat' => $selectedNaskah->riwayat,
                    ])
                </div>

                <!-- Dokumen & riwayat -->
                <div class="grid xl:grid-cols-[1.35fr_1fr] gap-6 items-start">
                    <div class="rounded-2xl bg-white border border-line p-5 sm:p-6">
                        <div class="flex items-baseline justify-between mb-4">
                            <h3 class="text-[11px] font-bold tracking-[0.16em] uppercase text-stone-400">Dokumen naskah</h3>
                            <span class="text-xs text-stone-400 tabular-nums">{{ $selectedNaskah->berkas->count() }} berkas</span>
                        </div>

                        <div class="divide-y divide-line">
                            @forelse ($selectedNaskah->berkas as $b)
                                @php $ext = strtoupper(pathinfo($b->nama_file_asli, PATHINFO_EXTENSION)) ?: 'FILE'; @endphp
                                <div class="py-3.5 first:pt-0 last:pb-0 flex items-center gap-3.5">
                                    <span class="w-10 h-10 rounded-lg bg-sand text-[10px] font-bold text-stone-500 flex items-center justify-center shrink-0">{{ $ext }}</span>
                                    <div class="min-w-0 flex-1">
                                        <div class="text-sm font-semibold text-stone-800">{{ $b->label_jenis }}</div>
                                        <div class="text-xs text-stone-400 truncate">
                                            {{ $b->isBerkasPenulis() ? 'Dokumen Anda' : 'Hasil penerbit' }} · {{ $b->created_at?->translatedFormat('d M Y') }}
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-1 shrink-0">
                                        <a href="{{ route('berkas.download', $b->id_berkas_naskah) }}"
                                            class="text-[13px] font-semibold text-forest-700 hover:bg-forest-50 px-3 py-1.5 rounded-md transition">Unduh</a>
                                        @if ($b->uploaded_by === $user->id_users)
                                            <form method="POST" action="{{ route('berkas.destroy', $b->id_berkas_naskah) }}"
                                                onsubmit="return confirm('Hapus berkas {{ $b->nama_file_asli }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-[13px] font-semibold text-stone-400 hover:text-rose-600 hover:bg-rose-50 px-2.5 py-1.5 rounded-md transition">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="py-8 text-center text-sm text-stone-400">Belum ada dokumen pada naskah ini.</div>
                            @endforelse
                        </div>
                    </div>

                    <div class="rounded-2xl bg-white border border-line p-5 sm:p-6">
                        <h3 class="text-[11px] font-bold tracking-[0.16em] uppercase text-stone-400 mb-4">Jejak riwayat</h3>
                        <div class="relative pl-5 border-l-2 border-line space-y-5">
                            @foreach ($selectedNaskah->riwayat as $r)
                                <div class="relative">
                                    <span class="absolute -left-[27px] top-1 w-3 h-3 rounded-full {{ $loop->first ? 'bg-forest-700 ring-4 ring-forest-100' : 'bg-stone-300' }}"></span>
                                    <div class="text-xs text-stone-400 tabular-nums">{{ $r->created_at?->translatedFormat('d M Y, H:i') }}</div>
                                    <div class="text-sm font-semibold text-stone-800 mt-0.5">{{ $r->tahapan->nama_tahapan ?? '-' }}</div>
                                    <div class="text-[13px] text-stone-600 leading-relaxed">{{ $r->catatan_aktivitas }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @else
                <div class="rounded-2xl bg-white border border-line p-14 text-center">
                    <div class="font-serif text-2xl font-semibold text-forest-900 mb-1.5">Belum ada naskah dipilih</div>
                    <p class="text-sm text-stone-500 mb-6">Ajukan naskah pertama Anda untuk mulai memantau proses penerbitan.</p>
                    <button type="button" onclick="document.getElementById('modal-ajukan').classList.remove('hidden')"
                        class="bg-forest-800 hover:bg-forest-900 text-white text-sm font-semibold px-5 py-3 rounded-lg transition">
                        Ajukan Naskah Baru
                    </button>
                </div>
            @endif
        </section>
    </div>
</main>

<!-- Modal ajukan naskah -->
<div id="modal-ajukan" class="{{ $errors->any() ? '' : 'hidden' }} fixed inset-0 bg-forest-900/50 z-50 flex items-center justify-center p-4">
    <div class="bg-paper rounded-2xl shadow-2xl w-full max-w-lg max-h-[90vh] flex flex-col overflow-hidden border border-line">
        <div class="px-6 py-5 border-b border-line flex justify-between items-start gap-4 shrink-0">
            <div>
                <h2 class="font-serif text-xl font-semibold text-forest-900">Ajukan naskah baru</h2>
                <p class="text-xs text-stone-500 mt-1">Isi judul dan lampirkan 3 dokumen persyaratan awal.</p>
            </div>
            <button type="button" onclick="document.getElementById('modal-ajukan').classList.add('hidden')"
                class="text-[13px] font-semibold text-stone-500 hover:text-forest-800 px-2 py-1">Tutup</button>
        </div>

        <div class="p-6 overflow-y-auto">
            @if ($errors->any())
                <div class="mb-4 bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-lg text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('penulis.naskah.store') }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-[13px] font-semibold text-stone-700 mb-1.5">Judul buku</label>
                    <input type="text" name="judul_naskah" value="{{ old('judul_naskah') }}" required
                        placeholder="Judul lengkap naskah"
                        class="w-full px-4 py-3 bg-white border border-line rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-forest-600/20 focus:border-forest-600">
                </div>

                <div class="space-y-3">
                    <div class="p-4 bg-white border border-line rounded-xl">
                        <label class="block text-[13px] font-semibold text-stone-800">1. Naskah mentah</label>
                        <p class="text-xs text-stone-500 mt-0.5 mb-3">Format .doc, .docx, atau .pdf. Maksimal 20 MB.</p>
                        <input type="file" name="naskah_awal" required class="w-full text-xs text-stone-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-forest-50 file:text-forest-800 hover:file:bg-forest-100">
                    </div>

                    <div class="p-4 bg-white border border-line rounded-xl">
                        <div class="flex items-center justify-between gap-2">
                            <label class="block text-[13px] font-semibold text-stone-800">2. Surat keaslian karya</label>
                            <a href="{{ route('template.surat-keaslian') }}" class="text-xs font-semibold text-forest-700 hover:underline">Unduh template</a>
                        </div>
                        <p class="text-xs text-stone-500 mt-0.5 mb-3">Isi dan tanda tangani template, lalu unggah kembali.</p>
                        <input type="file" name="surat_keaslian" required class="w-full text-xs text-stone-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-forest-50 file:text-forest-800 hover:file:bg-forest-100">
                    </div>

                    <div class="p-4 bg-white border border-line rounded-xl">
                        <label class="block text-[13px] font-semibold text-stone-800">3. Profil penulis</label>
                        <p class="text-xs text-stone-500 mt-0.5 mb-3">Biodata untuk halaman buku dan pengajuan ISBN.</p>
                        <input type="file" name="biografi_penulis" required class="w-full text-xs text-stone-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-forest-50 file:text-forest-800 hover:file:bg-forest-100">
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-1">
                    <button type="button" onclick="document.getElementById('modal-ajukan').classList.add('hidden')"
                        class="px-4 py-2.5 rounded-lg text-sm font-semibold text-stone-600 hover:bg-sand">Batal</button>
                    <button type="submit" class="bg-forest-800 hover:bg-forest-900 text-white font-semibold px-6 py-2.5 rounded-lg text-sm transition">
                        Kirim pengajuan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
