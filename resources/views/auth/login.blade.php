@extends('layouts.app')

@section('title', 'Masuk — Sistem Penerbitan PT. Nafal Global Nusantara')

@section('content')
<div class="flex-1 grid lg:grid-cols-[1.05fr_1fr]">
    <!-- Panel merek (desktop) -->
    <aside class="hidden lg:flex flex-col justify-between bg-forest-900 text-white p-14 xl:p-20">
        <div class="flex items-center gap-3">
            <span class="w-10 h-10 rounded-lg bg-gold-300 text-forest-900 font-serif font-bold text-xl flex items-center justify-center">N</span>
            <span class="font-serif text-lg font-semibold">Nafal Global Nusantara</span>
        </div>

        <div class="max-w-md">
            <p class="text-xs font-semibold tracking-[0.18em] uppercase text-gold-300 mb-4">Sistem Penerbitan Buku</p>
            <h1 class="font-serif text-[42px] leading-[1.12] font-semibold">Setiap naskah terlacak, dari masuk hingga siap cetak.</h1>
            <ul class="mt-9 space-y-5 text-[15px] text-forest-100">
                <li class="flex gap-4">
                    <span class="font-serif text-gold-300 text-lg leading-6 tabular-nums">01</span>
                    <span><strong class="text-white font-semibold">Pantau mandiri.</strong> Penulis melihat tahapan terkini tanpa harus bertanya ke Marketing.</span>
                </li>
                <li class="flex gap-4">
                    <span class="font-serif text-gold-300 text-lg leading-6 tabular-nums">02</span>
                    <span><strong class="text-white font-semibold">Dokumen terpusat.</strong> Naskah, surat keaslian, hingga sampul final tersimpan di satu kartu.</span>
                </li>
                <li class="flex gap-4">
                    <span class="font-serif text-gold-300 text-lg leading-6 tabular-nums">03</span>
                    <span><strong class="text-white font-semibold">Riwayat transparan.</strong> Setiap perpindahan tahap tercatat lengkap dengan tanggal dan jamnya.</span>
                </li>
            </ul>
        </div>

        <p class="text-xs text-forest-300">PT. Nafal Global Nusantara · Metro, Lampung</p>
    </aside>

    <!-- Formulir -->
    <section class="flex items-center justify-center p-6 sm:p-12">
        <div class="w-full max-w-[400px]">
            <div class="lg:hidden flex items-center gap-3 mb-10">
                <span class="w-10 h-10 rounded-lg bg-forest-800 text-gold-200 font-serif font-bold text-xl flex items-center justify-center">N</span>
                <span class="font-serif text-lg font-semibold text-forest-900">Nafal Global Nusantara</span>
            </div>

            <h2 class="font-serif text-[30px] leading-tight font-semibold text-forest-900">Selamat datang</h2>
            <p class="text-sm text-stone-500 mt-1.5 mb-8">Masuk dengan nomor HP yang terdaftar.</p>

            @if ($errors->any())
                <div class="mb-5 bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-lg text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" id="login-form" class="space-y-5">
                @csrf
                <div>
                    <label for="no_hp" class="block text-[13px] font-semibold text-stone-700 mb-1.5">Nomor HP / WhatsApp</label>
                    <input type="text" name="no_hp" id="no_hp" value="{{ old('no_hp') }}" required inputmode="tel"
                        placeholder="081234567890"
                        class="w-full px-4 py-3 bg-white border border-line rounded-lg text-sm tabular-nums focus:outline-none focus:ring-2 focus:ring-forest-600/20 focus:border-forest-600 transition">
                </div>
                <div>
                    <label for="password" class="block text-[13px] font-semibold text-stone-700 mb-1.5">Kata sandi</label>
                    <input type="password" name="password" id="password" required
                        placeholder="Masukkan kata sandi"
                        class="w-full px-4 py-3 bg-white border border-line rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-forest-600/20 focus:border-forest-600 transition">
                </div>
                <button type="submit"
                    class="w-full bg-forest-800 hover:bg-forest-900 text-white font-semibold py-3 rounded-lg text-sm transition">
                    Masuk
                </button>
            </form>

            <p class="text-sm text-stone-500 mt-5">
                Penulis baru?
                <a href="{{ route('register') }}" class="text-forest-700 font-semibold hover:underline">Buat akun</a>
            </p>

            <!-- Cek status tanpa login -->
            <div class="mt-9 pt-7 border-t border-line">
                <div class="text-[13px] font-semibold text-stone-800">Cek status naskah</div>
                <p class="text-xs text-stone-500 mt-0.5 mb-3">Cukup kode pelacakan, tanpa perlu masuk. Contoh: <span class="font-mono tabular-nums">NGN-2026-001</span></p>
                <form method="GET" action="{{ route('tracking.search') }}" class="flex gap-2">
                    <input type="text" name="kode" required placeholder="NGN-2026-001"
                        class="flex-1 min-w-0 px-4 py-2.5 bg-white border border-line rounded-lg text-sm font-mono uppercase tabular-nums focus:outline-none focus:ring-2 focus:ring-forest-600/20 focus:border-forest-600">
                    <button type="submit" class="shrink-0 px-5 py-2.5 rounded-lg text-sm font-semibold border border-forest-700 text-forest-800 hover:bg-forest-50 transition">
                        Lacak
                    </button>
                </form>
            </div>

            <!-- Akun demo -->
            <div class="mt-7 rounded-lg bg-gold-50 border border-gold-200 px-4 py-3.5">
                <div class="text-[11px] font-bold uppercase tracking-[0.14em] text-gold-600 mb-2.5">Akun demo</div>
                <div class="grid grid-cols-2 gap-2.5">
                    <button type="button" onclick="quickLogin('081234567890')"
                        class="text-left px-3 py-2 rounded-md bg-white border border-gold-200 hover:border-forest-400 transition">
                        <div class="text-[13px] font-semibold text-stone-800">Penulis</div>
                        <div class="text-[11px] text-stone-500">Ajukan &amp; pantau naskah</div>
                    </button>
                    <button type="button" onclick="quickLogin('082345678901')"
                        class="text-left px-3 py-2 rounded-md bg-white border border-gold-200 hover:border-forest-400 transition">
                        <div class="text-[13px] font-semibold text-stone-800">Tim Penerbit</div>
                        <div class="text-[11px] text-stone-500">Kelola papan Kanban</div>
                    </button>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
function quickLogin(hp) {
    document.getElementById('no_hp').value = hp;
    document.getElementById('password').value = 'password123';
    document.getElementById('login-form').submit();
}
</script>
@endpush
