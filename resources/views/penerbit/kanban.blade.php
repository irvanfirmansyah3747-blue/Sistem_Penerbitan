@extends('layouts.app')

@section('title', 'Papan Kanban Penerbit — PT. Nafal Global Nusantara')

@push('head')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
<style>
    .sortable-ghost { opacity: 0.45; background: #F1F7F3 !important; border: 2px dashed #3C7F5B !important; }
    .sortable-drag { box-shadow: 0 14px 30px rgba(20, 47, 36, 0.18) !important; transform: rotate(1deg); }
</style>
@endpush

@section('content')
@include('partials.topbar', ['sub' => 'Ruang Kerja Tim Penerbit', 'active' => 'kanban'])

<div class="max-w-[1680px] w-full mx-auto px-4 sm:px-8 pt-8 pb-5">
    <div class="flex flex-wrap items-end justify-between gap-5">
        <div>
            <p class="text-xs font-semibold tracking-[0.16em] uppercase text-gold-600 mb-2">Marketing &amp; Redaksi</p>
            <div class="flex items-center gap-3">
                <h1 class="font-serif text-3xl leading-tight font-semibold text-forest-900">Papan Penerbitan</h1>
                <span class="text-xs font-semibold text-forest-800 bg-forest-100 px-2.5 py-1 rounded-full tabular-nums">{{ $totalNaskah }} naskah</span>
            </div>
            <p class="text-sm text-stone-500 mt-2">
                Klik kartu untuk mengelola dokumen, lalu <strong class="text-stone-700">seret kartu</strong> ke kolom berikutnya. Proses hanya bisa maju.
                <span class="text-stone-400">Di HP: tekan-tahan sebentar, lalu geser.</span>
            </p>
        </div>

        <form method="GET" action="{{ route('penerbit.kanban') }}" class="flex items-center gap-2 w-full sm:w-auto">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari kode, judul, atau penulis"
                class="flex-1 sm:flex-none sm:w-72 px-4 py-2.5 bg-white border border-line rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-forest-600/20 focus:border-forest-600">
            <button type="submit" class="bg-forest-800 hover:bg-forest-900 text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition">Cari</button>
            @if ($q !== '')
                <a href="{{ route('penerbit.kanban') }}" class="text-sm font-semibold text-stone-500 hover:text-forest-800 px-1">Reset</a>
            @endif
        </form>
    </div>
</div>

<!-- Papan -->
<main class="flex-1 max-w-[1680px] w-full mx-auto px-3 sm:px-8 pb-10 overflow-x-auto">
    <div class="grid grid-flow-col auto-cols-[minmax(200px,1fr)] xl:grid-flow-row xl:grid-cols-[repeat(8,minmax(0,1fr))] gap-2.5 2xl:gap-3 items-start pb-3">
        @foreach ($tahapanList as $tahap)
            @php
                $isFinalCol = $loop->last;
                $jejakKolom = $riwayatLewat->get($tahap->id_tahapan, collect());
            @endphp
            <div class="rounded-2xl bg-sand border border-line p-2.5 xl:p-2 2xl:p-3 flex flex-col min-w-0">
                <!-- Header kolom -->
                <div class="flex items-center justify-between gap-2 px-1 pb-3">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="w-6 h-6 rounded-md text-[11px] font-bold flex items-center justify-center shrink-0 tabular-nums
                            {{ $isFinalCol ? 'bg-forest-800 text-gold-200' : 'bg-white text-forest-800 border border-line' }}">
                            {{ $tahap->urutan }}
                        </span>
                        <h2 class="text-[12.5px] font-bold text-forest-900 leading-tight" title="{{ $tahap->nama_tahapan }}">{{ $tahap->nama_tahapan }}</h2>
                    </div>
                    <span class="col-count text-[11px] font-bold text-stone-500 tabular-nums shrink-0">{{ $tahap->naskah->count() }}</span>
                </div>

                <!-- Area kartu -->
                <div class="grid grid-cols-[minmax(0,1fr)]">
                    <div class="kanban-col col-start-1 row-start-1 relative z-10 space-y-2.5 min-h-[170px]" data-tahapan-id="{{ $tahap->id_tahapan }}" data-urutan="{{ $tahap->urutan }}">
                        @foreach ($tahap->naskah as $kartu)
                            <div class="kanban-card group bg-white rounded-xl p-3 xl:p-2.5 2xl:p-3.5 border {{ $kartu->status_revisi === 'diminta' ? 'border-rose-400 ring-1 ring-rose-300/60' : ($kartu->status_revisi === 'dikirim' ? 'border-forest-500 ring-1 ring-forest-300/60' : 'border-line') }} shadow-sm hover:border-forest-400 hover:shadow-md cursor-pointer transition"
                                data-id="{{ $kartu->id_naskah }}"
                                data-revisi="{{ $kartu->status_revisi }}"
                                onclick="openCardModal({{ $kartu->id_naskah }})">
                                <div class="mb-2 flex flex-wrap items-center gap-1">
                                    <span class="inline-block font-mono tabular-nums text-[10px] font-semibold text-forest-700 bg-forest-50 px-1.5 py-0.5 rounded whitespace-nowrap">{{ $kartu->kode_naskah }}</span>
                                    @if ($kartu->status_revisi === 'diminta')
                                        <span class="inline-block text-[10px] font-bold text-rose-700 bg-rose-50 border border-rose-200 px-1.5 py-0.5 rounded whitespace-nowrap">Revisi</span>
                                    @elseif ($kartu->status_revisi === 'dikirim')
                                        <span class="inline-block text-[10px] font-bold text-forest-800 bg-forest-100 border border-forest-300 px-1.5 py-0.5 rounded whitespace-nowrap">Revisi masuk</span>
                                    @endif
                                </div>
                                <div class="text-[13px] font-semibold text-stone-900 leading-snug group-hover:text-forest-800 transition break-words">{{ $kartu->judul_naskah }}</div>
                                <div class="text-[11.5px] text-stone-500 truncate mt-1.5" title="{{ $kartu->penulis->nama_lengkap }}">{{ $kartu->penulis->nama_lengkap }}</div>
                                <div class="mt-3 pt-2.5 border-t border-line flex items-center justify-between gap-2 text-[11px] text-stone-500 tabular-nums">
                                    <span class="whitespace-nowrap">{{ $kartu->berkas->count() }} dokumen</span>
                                    <span class="whitespace-nowrap text-stone-400">{{ $kartu->updated_at?->translatedFormat('d M') }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Jejak naskah yang sudah melewati kolom ini (tampil saat kolom kosong) -->
                    <div class="empty-hint col-start-1 row-start-1 z-0 pointer-events-none {{ $tahap->naskah->isNotEmpty() ? 'hidden' : '' }}">
                        @if ($jejakKolom->isNotEmpty())
                            <div class="text-[10px] font-bold uppercase tracking-[0.14em] text-stone-400 mb-2 px-1">Sudah melewati tahap ini</div>
                            <div class="space-y-1.5">
                                @foreach ($jejakKolom as $j)
                                    <div class="rounded-lg border border-line bg-white/70 px-2.5 py-2">
                                        <div class="flex items-center justify-between gap-1">
                                            <span class="font-mono tabular-nums text-[10px] font-semibold text-forest-700 whitespace-nowrap">{{ $j->naskah->kode_naskah }}</span>
                                            <span class="text-[10px] text-stone-400 tabular-nums whitespace-nowrap">{{ $j->created_at?->translatedFormat('d M') }}</span>
                                        </div>
                                        <div class="text-[10.5px] text-stone-500 truncate mt-0.5">kini di {{ $j->naskah->tahapan->nama_tahapan ?? '-' }}</div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="h-full min-h-[170px] flex items-center justify-center rounded-xl border border-dashed border-stone-300">
                                <span class="text-xs text-stone-400">Belum ada naskah</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</main>

<!-- Modal detail kartu -->
<div id="card-modal" class="hidden fixed inset-0 bg-forest-900/50 z-50 flex items-center justify-center p-4"
    onclick="if(event.target === this) closeModal()">
    <div class="bg-paper rounded-2xl shadow-2xl border border-line w-full max-w-4xl max-h-[90vh] flex flex-col overflow-hidden">
        <div class="px-6 py-5 border-b border-line flex items-start justify-between gap-4">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2 mb-1.5">
                    <span id="m-kode" class="font-mono tabular-nums text-xs font-semibold text-forest-700 bg-forest-50 px-2.5 py-0.5 rounded"></span>
                    <span id="m-tahap-badge" class="text-xs font-semibold text-gold-600 bg-gold-50 border border-gold-200 px-2.5 py-0.5 rounded-full"></span>
                </div>
                <h3 id="m-judul" class="font-serif text-xl font-semibold text-forest-900 leading-snug"></h3>
                <p class="text-xs text-stone-500 mt-1">Penulis: <strong id="m-penulis" class="text-stone-700"></strong> · <span id="m-hp" class="tabular-nums"></span></p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <form id="m-delete-form" method="POST" onsubmit="return confirm('Hapus kartu naskah ini beserta seluruh berkas dan riwayatnya?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-[13px] font-semibold text-rose-600 hover:bg-rose-50 border border-rose-200 px-3 py-1.5 rounded-lg transition">Hapus</button>
                </form>
                <button type="button" onclick="closeModal()" class="text-[13px] font-semibold text-stone-600 hover:text-forest-800 border border-line bg-white px-3 py-1.5 rounded-lg transition">Tutup</button>
            </div>
        </div>

        <div class="p-6 overflow-y-auto grid grid-cols-1 lg:grid-cols-12 gap-7 text-sm">
            <!-- Kiri: dokumen -->
            <div class="lg:col-span-7 space-y-5">
                <div>
                    <h4 class="text-[11px] font-bold tracking-[0.16em] uppercase text-stone-400 mb-3">Dokumen naskah</h4>
                    <div id="m-berkas-list" class="space-y-2 max-h-64 overflow-y-auto pr-1"></div>
                </div>

                <form id="m-upload-form" method="POST" enctype="multipart/form-data" class="rounded-xl bg-white border border-line p-4 space-y-3">
                    @csrf
                    <div class="text-[13px] font-semibold text-stone-800">Unggah hasil pengerjaan</div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-stone-600 mb-1">Jenis dokumen</label>
                            <select name="jenis_berkas" class="w-full bg-white border border-line rounded-lg px-3 py-2 text-[13px]">
                                <option value="hasil_editing">Hasil Penyuntingan (Editing)</option>
                                <option value="hasil_layout">Hasil Tata Letak (Layout)</option>
                                <option value="desain_sampul">Desain Sampul</option>
                                <option value="label_isbn">Label &amp; Barcode ISBN</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-stone-600 mb-1">Pilih file</label>
                            <input type="file" name="file" required class="w-full text-xs text-stone-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-forest-50 file:text-forest-800 hover:file:bg-forest-100">
                        </div>
                    </div>
                    <button type="submit" class="bg-forest-800 hover:bg-forest-900 text-white font-semibold px-4 py-2 rounded-lg text-[13px] transition">Unggah ke kartu ini</button>
                </form>
            </div>

            <!-- Kanan: revisi, catatan & riwayat -->
            <div class="lg:col-span-5 space-y-6">
                <!-- Revisi: 3 langkah (minta -> penulis kirim -> selesai) -->
                <div class="rounded-xl border border-rose-200 bg-rose-50/50 p-4 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <div class="text-[13px] font-semibold text-rose-950">Revisi</div>
                        <span id="m-revisi-badge" class="hidden text-[11px] font-bold px-2 py-0.5 rounded-full"></span>
                    </div>

                    <form id="m-revisi-form" method="POST" class="space-y-2.5">
                        @csrf
                        <p class="text-xs text-rose-800/80 leading-relaxed">Ada typo atau kesalahan? Kartu tetap di tahap ini, hanya diberi tanda revisi.</p>
                        <textarea name="alasan_revisi" rows="2" required maxlength="500"
                            placeholder="Contoh: Typo di halaman 42 baris ke-3"
                            class="w-full bg-white border border-rose-200 rounded-lg px-3 py-2 text-[13px] focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500"></textarea>
                        <button type="submit" class="w-full bg-rose-700 hover:bg-rose-800 text-white font-semibold py-2 rounded-lg text-[13px] transition">Minta revisi</button>
                    </form>

                    <form id="m-revisi-selesai-form" method="POST" class="hidden space-y-2.5">
                        @csrf
                        <div class="rounded-lg bg-white border border-rose-200 px-3 py-2">
                            <div class="text-[11px] font-bold uppercase tracking-[0.12em] text-rose-700 mb-0.5">Alasan revisi</div>
                            <p id="m-revisi-alasan" class="text-[13px] text-rose-950 leading-relaxed"></p>
                        </div>
                        <p id="m-revisi-info" class="text-xs text-rose-800/80 leading-relaxed"></p>
                        <button type="submit" class="w-full bg-forest-800 hover:bg-forest-900 text-white font-semibold py-2 rounded-lg text-[13px] transition">Revisi selesai</button>
                    </form>
                </div>

                <form id="m-catatan-form" method="POST" class="rounded-xl bg-gold-50 border border-gold-200 p-4 space-y-3">
                    @csrf
                    <div>
                        <div class="text-[13px] font-semibold text-stone-800">Catatan untuk penulis</div>
                        <p class="text-xs text-stone-500">Tampil langsung di portal penulis.</p>
                    </div>
                    <textarea name="catatan_penerbit" id="m-catatan" rows="3"
                        placeholder="Informasi progres, ukuran cetak, atau permintaan revisi"
                        class="w-full bg-white border border-gold-200 rounded-lg px-3 py-2 text-[13px] focus:outline-none focus:ring-2 focus:ring-gold-400/30 focus:border-gold-400"></textarea>
                    <button type="submit" class="w-full bg-forest-800 hover:bg-forest-900 text-white font-semibold py-2 rounded-lg text-[13px] transition">Simpan catatan</button>
                    <p class="text-[11px] text-stone-500 leading-relaxed">Untuk memindahkan tahap, tutup jendela ini lalu seret kartu ke kolom berikutnya.</p>
                </form>

                <div>
                    <h4 class="text-[11px] font-bold tracking-[0.16em] uppercase text-stone-400 mb-3">Jejak riwayat</h4>
                    <div id="m-riwayat-list" class="relative pl-5 border-l-2 border-line space-y-4 max-h-52 overflow-y-auto pr-1"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const csrf = document.querySelector('meta[name="csrf-token"]').content;

function refreshColumns() {
    document.querySelectorAll('.kanban-col').forEach(col => {
        const wrap = col.closest('.rounded-2xl');
        const total = col.querySelectorAll('.kanban-card').length;
        wrap.querySelector('.col-count').textContent = total;
        wrap.querySelector('.empty-hint')?.classList.toggle('hidden', total > 0);
    });
}

document.querySelectorAll('.kanban-col').forEach(col => {
    new Sortable(col, {
        group: 'kanban',
        animation: 180,
        delay: 180,
        delayOnTouchOnly: true,
        touchStartThreshold: 5,
        ghostClass: 'sortable-ghost',
        dragClass: 'sortable-drag',
        onMove: function (evt) {
            // Naskah yang sedang direvisi ditahan: boleh diurutkan di kolomnya, tidak boleh pindah tahap
            if (evt.dragged.dataset.revisi && evt.to !== evt.from) {
                showKanbanToast('Naskah sedang direvisi. Selesaikan revisi dulu sebelum pindah tahap.', true);
                return false;
            }
            // Proses hanya boleh maju: tolak jika kolom tujuan lebih awal dari kolom asal
            if (parseInt(evt.to.dataset.urutan, 10) < parseInt(evt.from.dataset.urutan, 10)) {
                return false;
            }
        },
        onEnd: function (evt) {
            if (evt.from === evt.to && evt.oldIndex === evt.newIndex) {
                return;
            }
            const cardId = evt.item.dataset.id;
            const movedStage = evt.from !== evt.to;
            const orderedIds = Array.from(evt.to.querySelectorAll('.kanban-card')).map(el => parseInt(el.dataset.id, 10));

            refreshColumns();

            fetch(`/penerbit/naskah/${cardId}/move`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify({
                    tahapan_id: evt.to.dataset.tahapanId,
                    urutan_kartu: evt.newIndex + 1,
                    ordered_ids: orderedIds
                })
            })
            .then(r => r.json().then(res => ({ ok: r.ok, res })))
            .then(({ ok, res }) => {
                if (!ok) {
                    showKanbanToast(res.message || 'Perpindahan ditolak.', true);
                    setTimeout(() => location.reload(), 1200);
                } else if (movedStage && res.message) {
                    showKanbanToast(res.message);
                }
            });
        }
    });
});

function showKanbanToast(message, isError = false) {
    document.getElementById('kanban-live-toast')?.remove();
    const el = document.createElement('div');
    el.id = 'kanban-live-toast';
    el.className = 'fixed bottom-5 right-5 flex items-center gap-2.5 bg-forest-900 text-white pl-3.5 pr-4 py-3 rounded-xl shadow-xl text-sm font-medium z-[60]';
    el.innerHTML = `<span class="w-5 h-5 rounded-full ${isError ? 'bg-rose-400' : 'bg-gold-400'} text-forest-900 flex items-center justify-center text-xs font-bold">${isError ? '!' : '✓'}</span><span>${message}</span>`;
    document.body.appendChild(el);
    setTimeout(() => el.remove(), 3400);
}

function openCardModal(id) {
    fetch(`/penerbit/naskah/${id}`)
        .then(r => r.json())
        .then(d => {
            document.getElementById('m-kode').textContent = d.kode_naskah;
            document.getElementById('m-tahap-badge').textContent = 'Tahap: ' + d.nama_tahapan;
            document.getElementById('m-judul').textContent = d.judul_naskah;
            document.getElementById('m-penulis').textContent = d.penulis;
            document.getElementById('m-hp').textContent = d.no_hp;
            document.getElementById('m-catatan').value = d.catatan_penerbit || '';

            document.getElementById('m-revisi-form').action = `/penerbit/naskah/${id}/revisi`;
            document.getElementById('m-revisi-selesai-form').action = `/penerbit/naskah/${id}/revisi/selesai`;
            const revisiBadge = document.getElementById('m-revisi-badge');
            const revisiAktif = !!d.status_revisi;
            document.getElementById('m-revisi-form').classList.toggle('hidden', revisiAktif);
            document.getElementById('m-revisi-selesai-form').classList.toggle('hidden', !revisiAktif);
            revisiBadge.classList.toggle('hidden', !revisiAktif);
            if (revisiAktif) {
                const masuk = d.status_revisi === 'dikirim';
                revisiBadge.textContent = masuk ? 'Revisi masuk' : 'Menunggu penulis';
                revisiBadge.className = 'text-[11px] font-bold px-2 py-0.5 rounded-full ' + (masuk ? 'bg-forest-100 text-forest-800 border border-forest-300' : 'bg-rose-100 text-rose-700 border border-rose-200');
                document.getElementById('m-revisi-alasan').textContent = d.catatan_revisi || '';
                document.getElementById('m-revisi-info').textContent = masuk
                    ? 'Penulis sudah mengirim berkas revisi (lihat daftar dokumen). Periksa, lalu tutup revisi.'
                    : 'Menunggu penulis mengirim berkas perbaikan. Kartu ditahan di tahap ini sampai revisi selesai.';
            }

            document.getElementById('m-catatan-form').action = `/penerbit/naskah/${id}/catatan`;
            document.getElementById('m-upload-form').action = `/penerbit/naskah/${id}/berkas`;
            document.getElementById('m-delete-form').action = `/penerbit/naskah/${id}`;

            const berkasHtml = d.berkas.length
                ? d.berkas.map(b => {
                    const ext = (b.nama_file_asli.split('.').pop() || 'FILE').toUpperCase();
                    return `
                    <div class="flex items-center gap-3 bg-white border border-line rounded-xl px-3.5 py-2.5">
                        <span class="w-9 h-9 rounded-lg bg-sand text-[10px] font-bold text-stone-500 flex items-center justify-center shrink-0">${ext}</span>
                        <div class="min-w-0 flex-1">
                            <div class="text-[13px] font-semibold text-stone-800">${b.label_jenis}</div>
                            <div class="text-[11px] text-stone-400 truncate">${b.kategori} · ${b.nama_file_asli}</div>
                        </div>
                        <div class="flex items-center gap-1 shrink-0">
                            <a href="${b.download_url}" class="text-[13px] font-semibold text-forest-700 hover:bg-forest-50 px-2.5 py-1 rounded-md transition">Unduh</a>
                            <form method="POST" action="/berkas/${b.id_berkas_naskah}" onsubmit="return confirm('Hapus berkas ini?')">
                                <input type="hidden" name="_token" value="${csrf}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="text-[13px] font-semibold text-stone-400 hover:text-rose-600 hover:bg-rose-50 px-2 py-1 rounded-md transition">Hapus</button>
                            </form>
                        </div>
                    </div>`;
                }).join('')
                : '<div class="text-center py-6 text-stone-400 border border-dashed border-stone-300 rounded-xl">Belum ada berkas terunggah.</div>';
            document.getElementById('m-berkas-list').innerHTML = berkasHtml;

            document.getElementById('m-riwayat-list').innerHTML = d.riwayat.map((r, idx) => `
                <div class="relative">
                    <span class="absolute -left-[27px] top-1 w-3 h-3 rounded-full ${idx === 0 ? 'bg-forest-700 ring-4 ring-forest-100' : 'bg-stone-300'}"></span>
                    <div class="text-[11px] text-stone-400 tabular-nums">${r.created_at} · ${r.pelaku}</div>
                    <div class="text-[13px] font-semibold text-stone-800">${r.tahapan}</div>
                    <div class="text-xs text-stone-600 leading-snug">${r.catatan_aktivitas}</div>
                </div>`).join('');

            document.getElementById('card-modal').classList.remove('hidden');
        });
}

function closeModal() {
    document.getElementById('card-modal').classList.add('hidden');
}
</script>
@endpush
