@extends('layouts.app')

@section('title', 'Pengaturan Tahapan Kanban — Tim Penerbit')

@section('content')
<!-- Clean White Topbar (matching Kanban) -->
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

            <nav class="hidden md:flex items-center gap-1 bg-slate-100 p-1 rounded-xl">
                <a href="{{ route('penerbit.kanban') }}"
                    class="px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
                    Papan Kanban
                </a>
                <a href="{{ route('penerbit.tahapan.index') }}"
                    class="px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-white text-indigo-700 shadow-sm">
                    Pengaturan Tahapan
                </a>
            </nav>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('penerbit.kanban') }}" class="md:hidden text-xs font-semibold text-indigo-600">
                &larr; Papan Kanban
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-xs font-semibold text-slate-600 hover:text-slate-900 bg-slate-100 hover:bg-slate-200/70 px-3.5 py-1.5 rounded-xl transition">
                    Keluar
                </button>
            </form>
        </div>
    </div>
</header>

<main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 py-7 space-y-6">
    <div>
        <h1 class="text-xl font-bold text-slate-900 tracking-tight">Pengaturan Kolom Tahapan Penerbitan</h1>
        <p class="text-xs text-slate-500 mt-0.5">Atur urutan kolom pada papan Kanban beserta teks keterangan status yang muncul otomatis di layar penulis.</p>
    </div>

    @if ($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-xs font-medium">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Form Tambah Tahapan -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm">
        <h2 class="text-sm font-bold text-slate-900 mb-3">Tambah Kolom Tahapan Baru</h2>
        <form method="POST" action="{{ route('penerbit.tahapan.store') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
            @csrf
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Urutan</label>
                <input type="number" name="urutan" required min="1" value="{{ $tahapanList->count() + 1 }}"
                    class="w-full bg-slate-50 focus:bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs">
            </div>
            <div class="md:col-span-3">
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Kolom Kanban</label>
                <input type="text" name="nama_tahapan" required placeholder="Contoh: Revisi Penulis"
                    class="w-full bg-slate-50 focus:bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs">
            </div>
            <div class="md:col-span-5">
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Teks Status untuk Penulis</label>
                <input type="text" name="keterangan_status" required placeholder="Keterangan yang dilihat penulis..."
                    class="w-full bg-slate-50 focus:bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs">
            </div>
            <div class="md:col-span-2">
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 rounded-xl text-xs shadow-sm transition">
                    + Tambah
                </button>
            </div>
        </form>
    </div>

    <!-- Daftar Tahapan -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-sm">
        <div class="hidden md:grid md:grid-cols-12 gap-3 px-3 pb-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">
            <div class="col-span-1">Urutan</div>
            <div class="col-span-3">Nama Kolom</div>
            <div class="col-span-5">Keterangan Status Penulis</div>
            <div class="col-span-3 text-right">Aksi</div>
        </div>

        <div class="space-y-2.5">
            @foreach ($tahapanList as $t)
                <div class="border border-slate-200/80 rounded-xl p-3 bg-slate-50/50 flex flex-wrap md:grid md:grid-cols-12 items-center gap-2.5">
                    <form method="POST" action="{{ route('penerbit.tahapan.update', $t->id_tahapan) }}" class="w-full md:col-span-10 grid grid-cols-1 md:grid-cols-10 gap-2.5 items-center">
                        @csrf
                        @method('PUT')
                        <div class="md:col-span-1">
                            <input type="number" name="urutan" value="{{ $t->urutan }}" min="1" required
                                class="w-full border border-slate-200 rounded-lg px-2.5 py-1.5 text-xs bg-white font-bold text-center">
                        </div>
                        <div class="md:col-span-3">
                            <input type="text" name="nama_tahapan" value="{{ $t->nama_tahapan }}" required
                                class="w-full border border-slate-200 rounded-lg px-3 py-1.5 text-xs bg-white font-semibold">
                        </div>
                        <div class="md:col-span-5">
                            <input type="text" name="keterangan_status" value="{{ $t->keterangan_status }}" required
                                class="w-full border border-slate-200 rounded-lg px-3 py-1.5 text-xs bg-white text-slate-600">
                        </div>
                        <div class="md:col-span-1">
                            <button type="submit" class="w-full bg-white hover:bg-indigo-50 text-indigo-600 border border-slate-200 hover:border-indigo-300 text-xs font-semibold py-1.5 rounded-lg transition">
                                Simpan
                            </button>
                        </div>
                    </form>

                    <div class="md:col-span-2 flex justify-end">
                        <form method="POST" action="{{ route('penerbit.tahapan.destroy', $t->id_tahapan) }}"
                            onsubmit="return confirm('Hapus tahapan {{ $t->nama_tahapan }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="text-xs font-semibold px-3 py-1.5 rounded-lg transition {{ $t->naskah_count > 0 ? 'text-slate-400 bg-slate-100 cursor-not-allowed' : 'text-rose-600 hover:bg-rose-50' }}"
                                {{ $t->naskah_count > 0 ? 'disabled title=Masih_digunakan_naskah' : '' }}>
                                Hapus ({{ $t->naskah_count }})
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</main>
@endsection
