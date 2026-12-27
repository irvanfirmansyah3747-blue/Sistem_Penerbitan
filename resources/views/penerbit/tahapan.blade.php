@extends('layouts.app')

@section('title', 'Pengaturan Tahapan — Tim Penerbit')

@section('content')
@include('partials.topbar', ['sub' => 'Ruang Kerja Tim Penerbit', 'active' => 'tahapan'])

<main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-8 py-10 space-y-8">
    <div>
        <p class="text-xs font-semibold tracking-[0.16em] uppercase text-gold-600 mb-2">Pengaturan</p>
        <h1 class="font-serif text-3xl leading-tight font-semibold text-forest-900">Tahapan penerbitan</h1>
        <p class="text-sm text-stone-500 mt-2 max-w-xl">Atur urutan kolom pada papan Kanban dan teks status yang dilihat penulis pada setiap tahap.</p>
    </div>

    @if ($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-lg text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Daftar tahapan -->
    <section class="rounded-2xl bg-white border border-line">
        <div class="hidden md:grid grid-cols-12 gap-3 px-5 py-3 border-b border-line text-[11px] font-bold uppercase tracking-[0.14em] text-stone-400">
            <div class="col-span-1">Urutan</div>
            <div class="col-span-3">Nama kolom</div>
            <div class="col-span-5">Teks status untuk penulis</div>
            <div class="col-span-3 text-right">Aksi</div>
        </div>

        <div class="divide-y divide-line">
            @foreach ($tahapanList as $t)
                <div class="px-5 py-3.5 grid md:grid-cols-12 gap-3 items-center">
                    <form method="POST" action="{{ route('penerbit.tahapan.update', $t->id_tahapan) }}" class="md:col-span-10 grid md:grid-cols-10 gap-3 items-center">
                        @csrf
                        @method('PUT')
                        <input type="number" name="urutan" value="{{ $t->urutan }}" min="1" required
                            class="md:col-span-1 w-full border border-line rounded-lg px-2.5 py-2 text-sm font-bold text-center tabular-nums focus:outline-none focus:ring-2 focus:ring-forest-600/20 focus:border-forest-600">
                        <input type="text" name="nama_tahapan" value="{{ $t->nama_tahapan }}" required
                            class="md:col-span-3 w-full border border-line rounded-lg px-3 py-2 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-forest-600/20 focus:border-forest-600">
                        <input type="text" name="keterangan_status" value="{{ $t->keterangan_status }}" required
                            class="md:col-span-5 w-full border border-line rounded-lg px-3 py-2 text-sm text-stone-600 focus:outline-none focus:ring-2 focus:ring-forest-600/20 focus:border-forest-600">
                        <button type="submit" class="md:col-span-1 text-[13px] font-semibold text-forest-700 border border-line hover:border-forest-400 hover:bg-forest-50 rounded-lg py-2 transition">Simpan</button>
                    </form>

                    <div class="md:col-span-2 flex justify-end">
                        <form method="POST" action="{{ route('penerbit.tahapan.destroy', $t->id_tahapan) }}"
                            onsubmit="return confirm('Hapus tahapan {{ $t->nama_tahapan }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="text-[13px] font-semibold px-3 py-2 rounded-lg transition {{ $t->naskah_count > 0 ? 'text-stone-300 cursor-not-allowed' : 'text-rose-600 hover:bg-rose-50' }}"
                                {{ $t->naskah_count > 0 ? 'disabled title="Masih dipakai oleh naskah"' : '' }}>
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Tambah tahapan -->
    <section class="rounded-2xl bg-sand border border-line p-5 sm:p-6">
        <h2 class="font-serif text-lg font-semibold text-forest-900 mb-4">Tambah tahapan baru</h2>
        <form method="POST" action="{{ route('penerbit.tahapan.store') }}" class="grid md:grid-cols-12 gap-3 items-end">
            @csrf
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-stone-600 mb-1.5">Urutan</label>
                <input type="number" name="urutan" required min="1" value="{{ $tahapanList->count() + 1 }}"
                    class="w-full bg-white border border-line rounded-lg px-3 py-2.5 text-sm tabular-nums focus:outline-none focus:ring-2 focus:ring-forest-600/20 focus:border-forest-600">
            </div>
            <div class="md:col-span-3">
                <label class="block text-xs font-semibold text-stone-600 mb-1.5">Nama kolom</label>
                <input type="text" name="nama_tahapan" required placeholder="Contoh: Revisi Penulis"
                    class="w-full bg-white border border-line rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-forest-600/20 focus:border-forest-600">
            </div>
            <div class="md:col-span-5">
                <label class="block text-xs font-semibold text-stone-600 mb-1.5">Teks status untuk penulis</label>
                <input type="text" name="keterangan_status" required placeholder="Keterangan yang dilihat penulis"
                    class="w-full bg-white border border-line rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-forest-600/20 focus:border-forest-600">
            </div>
            <div class="md:col-span-2">
                <button type="submit" class="w-full bg-forest-800 hover:bg-forest-900 text-white font-semibold py-2.5 rounded-lg text-sm transition">Tambah</button>
            </div>
        </form>
    </section>
</main>
@endsection
