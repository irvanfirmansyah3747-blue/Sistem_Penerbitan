@extends('layouts.app')

@section('title', 'Papan Kanban Penerbit — PT. Nafal Global Nusantara')

@push('head')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
<style>
    .kanban-col:not(:empty) + .empty-hint { display: none; }
    .sortable-ghost { opacity: 0.45; background: #eef2ff !important; border: 2px dashed #6366f1 !important; }
    .sortable-drag { box-shadow: 0 12px 28px rgba(15, 23, 42, 0.16) !important; transform: rotate(1deg); }
</style>
@endpush

@section('content')
<!-- Clean White Topbar -->
<header class="bg-white border-b border-slate-200/80 sticky top-0 z-30">
    <div class="max-w-[1680px] mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
        <div class="flex items-center gap-6">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-indigo-600 text-white font-extrabold text-sm flex items-center justify-center shadow-sm shadow-indigo-200">
                    N
                </div>
                <div>
                    <div class="text-sm font-bold text-slate-900 leading-tight">Nafal Global Nusantara</div>
                    <div class="text-[11px] text-slate-500">Ruang Kerja Tim Penerbit (Marketing &amp; Redaksi)</div>
                </div>
            </div>

            <!-- Navigation Tabs -->
            <nav class="hidden md:flex items-center gap-1 bg-slate-100 p-1 rounded-xl">
                <a href="{{ route('penerbit.kanban') }}"
                    class="px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-white text-indigo-700 shadow-sm">
                    Papan Kanban
                </a>
                <a href="{{ route('penerbit.tahapan.index') }}"
                    class="px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
                    Pengaturan Tahapan
                </a>
            </nav>
        </div>

        <div class="flex items-center gap-2 sm:gap-3">
            <a href="{{ route('penerbit.tahapan.index') }}" class="md:hidden text-xs font-semibold text-indigo-600 bg-indigo-50 px-3 py-1.5 rounded-xl">
                Tahapan
            </a>
            <div class="hidden sm:flex items-center gap-2 bg-slate-100 px-3 py-1.5 rounded-full">
                <span class="w-2 h-2 rounded-full bg-indigo-500"></span>
                <span class="text-xs font-semibold text-slate-700">{{ Auth::user()->nama_lengkap }}</span>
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

<!-- Action & Workflow Guide Subheader -->
<div class="max-w-[1680px] w-full mx-auto px-4 sm:px-6 pt-5 pb-3">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5">
                <h1 class="text-lg font-bold text-slate-900 tracking-tight">Papan Alur Penerbitan Naskah</h1>
                <span class="text-xs font-bold text-indigo-700 bg-indigo-50 px-2.5 py-0.5 rounded-full">
                    {{ $totalNaskah }} Naskah
                </span>
            </div>
            <!-- Clear 3-step visual workflow hint -->
            <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500 mt-1">
                <span>Alur kerja:</span>
                <span class="font-medium text-slate-700">1. Klik kartu untuk cek &amp; unggah berkas</span>
                <span class="text-slate-300">&rarr;</span>
                <span class="font-medium text-slate-700">2. Drag &amp; Drop kartu ke kolom tahapan tujuan</span>
                <span class="text-[11px] text-slate-400">(di HP: tekan-tahan sebentar lalu geser)</span>
            </div>
        </div>

        <!-- Search Bar -->
        <form method="GET" action="{{ route('penerbit.kanban') }}" class="flex items-center gap-2 w-full sm:w-auto">
            <div class="relative flex-1 sm:flex-initial">
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari kode, judul, atau penulis..."
                    class="bg-white border border-slate-200/90 text-slate-800 text-xs pl-3.5 pr-3 py-2 rounded-xl w-full sm:w-64 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 shadow-sm">
            </div>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-3.5 py-2 rounded-xl text-xs font-semibold shadow-sm transition">
                Cari
            </button>
            @if ($q !== '')
                <a href="{{ route('penerbit.kanban') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800 px-2 py-2">
                    Reset
                </a>
            @endif
        </form>
    </div>
</div>

<!-- Kanban Board -->
<main class="flex-1 max-w-[1680px] w-full mx-auto px-4 sm:px-6 pb-8 overflow-x-auto">
    <div class="grid grid-flow-col auto-cols-[minmax(225px,1fr)] gap-3.5 items-start pt-2 pb-3">
        @foreach ($tahapanList as $tahap)
            @php $isFinalCol = $loop->last; @endphp
            <div class="bg-slate-100/80 border border-slate-200/80 rounded-2xl p-3 flex flex-col">
                <!-- Column Header -->
                <div class="flex items-center justify-between gap-2 pb-2.5 mb-2.5 border-b border-slate-200/80">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="w-5 h-5 rounded-md text-[11px] font-bold flex items-center justify-center shrink-0 {{ $isFinalCol ? 'bg-emerald-100 text-emerald-700' : 'bg-white text-slate-700 border border-slate-200' }}">
                            {{ $tahap->urutan }}
                        </span>
                        <h2 class="text-xs font-bold text-slate-800 truncate" title="{{ $tahap->nama_tahapan }}">
                            {{ $tahap->nama_tahapan }}
                        </h2>
                    </div>
                    <span class="shrink-0 bg-white text-slate-600 border border-slate-200/80 text-[11px] font-bold px-2 py-0.5 rounded-full col-count">
                        {{ $tahap->naskah->count() }}
                    </span>
                </div>

                <!-- Sortable Cards Container -->
                <div class="relative">
                    <div class="kanban-col space-y-2.5 min-h-[110px]" data-tahapan-id="{{ $tahap->id_tahapan }}">
                        @foreach ($tahap->naskah as $kartu)
                            <div class="kanban-card group bg-white rounded-xl p-3.5 border border-slate-200/90 shadow-sm hover:border-indigo-300 hover:shadow-md cursor-pointer transition"
                                data-id="{{ $kartu->id_naskah }}"
                                onclick="openCardModal({{ $kartu->id_naskah }})">
                                <div class="flex items-center justify-between gap-2 mb-2">
                                    <span class="font-mono text-[10.5px] font-bold text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded-md">
                                        {{ $kartu->kode_naskah }}
                                    </span>
                                    <span class="text-[10.5px] text-slate-400 font-medium">
                                        {{ $kartu->updated_at?->format('d M') }}
                                    </span>
                                </div>

                                <div class="text-xs font-bold text-slate-900 leading-snug mb-2 group-hover:text-indigo-700 transition">
                                    {{ $kartu->judul_naskah }}
                                </div>

                                <div class="text-[11px] text-slate-500 truncate mb-3" title="{{ $kartu->penulis->nama_lengkap }}">
                                    {{ $kartu->penulis->nama_lengkap }}
                                </div>

                                <div class="pt-2.5 border-t border-slate-100 flex items-center justify-between text-[11px]">
                                    <span class="font-semibold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-md">
                                        {{ $kartu->berkas->count() }} dokumen
                                    </span>
                                    <span class="font-semibold text-indigo-600 group-hover:translate-x-0.5 transition">
                                        Kelola &rarr;
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Subtle Empty Hint (otomatis tersembunyi bila ada kartu) -->
                    <div class="empty-hint pointer-events-none absolute inset-0 flex items-center justify-center border border-dashed border-slate-300/80 rounded-xl">
                        <span class="text-[11px] text-slate-400 font-medium">Belum ada naskah</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</main>

<!-- Clean Two-Column Modal Detail Kartu -->
<div id="card-modal" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-[1px] z-50 flex items-center justify-center p-4"
    onclick="if(event.target === this) closeModal()">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-4xl max-h-[90vh] flex flex-col overflow-hidden">
        <!-- Modal Header -->
        <div class="px-6 py-4 border-b border-slate-100 flex items-start justify-between gap-4 bg-white">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span id="m-kode" class="font-mono text-xs font-bold text-indigo-700 bg-indigo-50 px-2.5 py-0.5 rounded-md"></span>
                    <span id="m-tahap-badge" class="text-xs font-semibold text-slate-600 bg-slate-100 px-2.5 py-0.5 rounded-full"></span>
                </div>
                <h3 id="m-judul" class="text-base font-bold text-slate-900 leading-snug"></h3>
                <p class="text-xs text-slate-500 mt-0.5">
                    Penulis: <strong id="m-penulis" class="text-slate-700"></strong> (<span id="m-hp"></span>)
                </p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <form id="m-delete-form" method="POST" onsubmit="return confirm('Hapus kartu naskah ini beserta seluruh berkas dan riwayatnya?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:bg-rose-50 border border-rose-200 px-3 py-1.5 rounded-lg transition">
                        Hapus Naskah
                    </button>
                </form>
                <button type="button" onclick="closeModal()"
                    class="text-xs font-semibold text-slate-500 hover:text-slate-800 bg-slate-100 hover:bg-slate-200 px-3 py-1.5 rounded-lg">
                    Tutup
                </button>
            </div>
        </div>

        <!-- Modal Body: 2 Clear Columns -->
        <div class="p-6 overflow-y-auto grid grid-cols-1 lg:grid-cols-12 gap-6 text-xs">
            <!-- Kiri (7 kolom): Arsip Dokumen & Upload Hasil -->
            <div class="lg:col-span-7 space-y-4">
                <div>
                    <h4 class="text-xs font-bold text-slate-900 mb-0.5">1. Arsip Dokumen Naskah</h4>
                    <p class="text-[11px] text-slate-500 mb-3">Unduh berkas dari penulis atau unggah hasil pengerjaan tahap ini</p>
                    <div id="m-berkas-list" class="space-y-2 max-h-60 overflow-y-auto pr-1"></div>
                </div>

                <!-- Upload Form -->
                <form id="m-upload-form" method="POST" enctype="multipart/form-data"
                    class="bg-slate-50 border border-slate-200/80 rounded-xl p-4 space-y-3">
                    @csrf
                    <div class="font-bold text-slate-800">Unggah Berkas Hasil Pengerjaan</div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Jenis Dokumen</label>
                            <select name="jenis_berkas" class="w-full bg-white border border-slate-200 rounded-lg px-2.5 py-2 text-xs">
                                <option value="hasil_editing">Hasil Penyuntingan (Editing)</option>
                                <option value="hasil_layout">Hasil Tata Letak (Layout)</option>
                                <option value="label_isbn">Label &amp; Barcode ISBN</option>
                                <option value="desain_sampul">Desain Sampul Final</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Pilih File</label>
                            <input type="file" name="file" required
                                class="w-full bg-white border border-slate-200 rounded-lg p-1.5 text-xs text-slate-600">
                        </div>
                    </div>
                    <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white font-semibold px-4 py-2 rounded-lg text-xs transition">
                        Unggah Dokumen ke Kartu Ini
                    </button>
                </form>
            </div>

            <!-- Kanan (5 kolom): Catatan Penerbit & Riwayat -->
            <div class="lg:col-span-5 space-y-5">
                <form id="m-catatan-form" method="POST" class="bg-indigo-50/50 border border-indigo-100 rounded-xl p-4 space-y-3">
                    @csrf
                    <div>
                        <h4 class="text-xs font-bold text-slate-900">2. Catatan untuk Penulis</h4>
                        <p class="text-[11px] text-slate-500">Tampil otomatis di dasbor monitoring penulis</p>
                    </div>

                    <div>
                        <textarea name="catatan_penerbit" id="m-catatan" rows="3"
                            placeholder="Tulis informasi progres, ukuran cetak, atau catatan revisi untuk penulis..."
                            class="w-full bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500"></textarea>
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-xl text-xs shadow-sm transition">
                        Simpan Catatan Penerbit
                    </button>

                    <div class="text-[11px] text-slate-500 bg-white/80 border border-indigo-100 rounded-lg px-3 py-2">
                        <strong>Tips Kanban:</strong> Untuk memindahkan tahapan naskah, cukup tutup popup ini lalu <strong>geser (drag &amp; drop)</strong> kartu langsung ke kolom tujuan.
                    </div>
                </form>

                <!-- Riwayat Ringkas -->
                <div>
                    <h4 class="text-xs font-bold text-slate-900 mb-2.5">Jejak Riwayat Kartu</h4>
                    <div id="m-riwayat-list" class="relative pl-3.5 border-l-2 border-slate-200 space-y-3 max-h-48 overflow-y-auto pr-1"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const csrf = document.querySelector('meta[name="csrf-token"]').content;

document.querySelectorAll('.kanban-col').forEach(col => {
    new Sortable(col, {
        group: 'kanban',
        animation: 180,
        delay: 180,
        delayOnTouchOnly: true,
        touchStartThreshold: 5,
        ghostClass: 'sortable-ghost',
        dragClass: 'sortable-drag',
        onEnd: function (evt) {
            if (evt.from === evt.to && evt.oldIndex === evt.newIndex) {
                return;
            }
            const cardId = evt.item.dataset.id;
            const targetTahapId = evt.to.dataset.tahapanId;
            const urutanKartu = evt.newIndex + 1;
            const orderedIds = Array.from(evt.to.querySelectorAll('.kanban-card')).map(el => parseInt(el.dataset.id, 10));
            const movedStage = evt.from !== evt.to;

            document.querySelectorAll('.kanban-col').forEach(c => {
                c.closest('.rounded-2xl').querySelector('.col-count').textContent = c.children.length;
            });

            fetch(`/penerbit/naskah/${cardId}/move`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify({
                    tahapan_id: targetTahapId,
                    urutan_kartu: urutanKartu,
                    ordered_ids: orderedIds
                })
            })
            .then(r => r.json())
            .then(res => {
                if (movedStage && res.message) {
                    showKanbanToast(res.message);
                }
            });
        }
    });
});

function showKanbanToast(message) {
    document.getElementById('kanban-live-toast')?.remove();
    const el = document.createElement('div');
    el.id = 'kanban-live-toast';
    el.className = 'fixed bottom-5 right-5 flex items-center gap-2.5 bg-slate-900 text-white px-4 py-3 rounded-xl shadow-xl border border-slate-700 text-xs font-medium z-50 transition';
    el.innerHTML = `<span class="w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center font-bold">✓</span><span>${message}</span>`;
    document.body.appendChild(el);
    setTimeout(() => el.remove(), 3200);
}

function openCardModal(id) {
    fetch(`/penerbit/naskah/${id}`)
        .then(r => r.json())
        .then(d => {
            document.getElementById('m-kode').textContent = d.kode_naskah;
            document.getElementById('m-tahap-badge').textContent = 'Tahap Saat Ini: ' + d.nama_tahapan;
            document.getElementById('m-judul').textContent = d.judul_naskah;
            document.getElementById('m-penulis').textContent = d.penulis;
            document.getElementById('m-hp').textContent = d.no_hp;
            document.getElementById('m-catatan').value = d.catatan_penerbit || '';

            document.getElementById('m-catatan-form').action = `/penerbit/naskah/${id}/catatan`;
            document.getElementById('m-upload-form').action = `/penerbit/naskah/${id}/berkas`;
            document.getElementById('m-delete-form').action = `/penerbit/naskah/${id}`;

            const berkasHtml = d.berkas.length
                ? d.berkas.map(b => `
                    <div class="flex justify-between items-center bg-slate-50 border border-slate-200/80 rounded-xl px-3.5 py-2.5 gap-3">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-slate-800">${b.label_jenis}</span>
                                <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full ${b.kategori === 'Syarat Awal' ? 'bg-slate-200/70 text-slate-600' : 'bg-indigo-50 text-indigo-700'}">
                                    ${b.kategori}
                                </span>
                            </div>
                            <div class="text-[11px] text-slate-500 truncate mt-0.5">${b.nama_file_asli}</div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <a href="${b.download_url}" class="bg-white border border-slate-200 hover:border-indigo-300 text-indigo-600 font-semibold px-2.5 py-1 rounded-lg">Unduh</a>
                            <form method="POST" action="/berkas/${b.id_berkas_naskah}" onsubmit="return confirm('Hapus berkas ini?')">
                                <input type="hidden" name="_token" value="${csrf}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="text-rose-600 hover:bg-rose-50 font-semibold px-2 py-1 rounded-lg">Hapus</button>
                            </form>
                        </div>
                    </div>`).join('')
                : '<div class="text-center py-6 text-slate-400 border border-dashed border-slate-200 rounded-xl">Belum ada berkas terunggah.</div>';
            document.getElementById('m-berkas-list').innerHTML = berkasHtml;

            const riwayatHtml = d.riwayat.map((r, idx) => `
                <div class="relative">
                    <span class="absolute -left-[19px] top-1 w-2 h-2 rounded-full ${idx === 0 ? 'bg-indigo-600' : 'bg-slate-300'}"></span>
                    <div class="text-[10.5px] text-slate-400">${r.created_at} &bull; ${r.pelaku}</div>
                    <div class="font-bold text-slate-800">${r.tahapan}</div>
                    <div class="text-slate-600 leading-snug">${r.catatan_aktivitas}</div>
                </div>`).join('');
            document.getElementById('m-riwayat-list').innerHTML = riwayatHtml;

            document.getElementById('card-modal').classList.remove('hidden');
        });
}

function closeModal() {
    document.getElementById('card-modal').classList.add('hidden');
}
</script>
@endpush
