@extends('layouts.app')

@section('title', 'Masuk — Sistem Penerbitan PT. Nafal Global Nusantara')

@section('content')
<div class="flex-1 flex items-center justify-center p-6">
    <div class="w-full max-w-[420px]">
        <!-- Brand Header -->
        <div class="text-center mb-7">
            <div class="w-12 h-12 rounded-2xl bg-indigo-600 text-white font-extrabold text-lg flex items-center justify-center mx-auto shadow-md shadow-indigo-200 mb-3">
                N
            </div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Nafal Global Nusantara</h1>
            <p class="text-xs text-slate-500 mt-1">Sistem Pengelolaan Naskah &amp; Monitoring Penerbitan Buku</p>
        </div>

        <!-- Card Login -->
        <div class="bg-white border border-slate-200/80 rounded-2xl shadow-sm p-7">
            <h2 class="text-base font-bold text-slate-900 mb-1">Masuk ke Akun Anda</h2>
            <p class="text-xs text-slate-500 mb-5">Gunakan nomor WhatsApp/HP yang terdaftar.</p>

            @if ($errors->any())
                <div class="mb-4 bg-rose-50 border border-rose-200 text-rose-700 px-3.5 py-2.5 rounded-xl text-xs font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" id="login-form" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nomor HP / WhatsApp</label>
                    <input type="text" name="no_hp" id="no_hp" value="{{ old('no_hp') }}" required
                        placeholder="Contoh: 081234567890"
                        class="w-full px-3.5 py-2.5 bg-slate-50 focus:bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
                    <input type="password" name="password" id="password" required
                        placeholder="Masukkan kata sandi"
                        class="w-full px-3.5 py-2.5 bg-slate-50 focus:bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
                </div>
                <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-xl text-sm shadow-sm shadow-indigo-200 transition">
                    Masuk Sekarang
                </button>
            </form>

            <!-- Demo Quick Access -->
            <div class="mt-6 pt-5 border-t border-slate-100">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-2.5 text-center">
                    Akses Cepat Demo
                </p>
                <div class="grid grid-cols-2 gap-2.5">
                    <button type="button" onclick="quickLogin('081234567890')"
                        class="group text-left p-2.5 rounded-xl border border-slate-200 hover:border-indigo-300 hover:bg-indigo-50/50 transition">
                        <div class="text-xs font-bold text-slate-800 group-hover:text-indigo-700">Portal Penulis</div>
                        <div class="text-[11px] text-slate-400 mt-0.5">Pantau &amp; ajukan naskah</div>
                    </button>
                    <button type="button" onclick="quickLogin('082345678901')"
                        class="group text-left p-2.5 rounded-xl border border-slate-200 hover:border-indigo-300 hover:bg-indigo-50/50 transition">
                        <div class="text-xs font-bold text-slate-800 group-hover:text-indigo-700">Tim Penerbit</div>
                        <div class="text-[11px] text-slate-400 mt-0.5">Kelola papan Kanban</div>
                    </button>
                </div>
            </div>
        </div>

        <!-- Quick Tracking Box -->
        <div class="bg-white border border-slate-200/80 rounded-2xl shadow-sm p-5 mt-4">
            <div class="text-xs font-bold text-slate-800 mb-1">Cek Status Naskah Cepat</div>
            <p class="text-[11px] text-slate-500 mb-3">Masukkan kode pelacakan tanpa perlu login (contoh: <span class="font-mono font-semibold text-indigo-600">NGN-2026-001</span>)</p>
            <form method="GET" action="{{ route('tracking.search') }}" class="flex gap-2">
                <input type="text" name="kode" required placeholder="Ketik kode naskah..."
                    class="flex-1 px-3 py-2 bg-slate-50 focus:bg-white border border-slate-200 rounded-xl text-xs font-mono uppercase focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500">
                <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white font-semibold px-4 py-2 rounded-xl text-xs shrink-0 transition">
                    Lacak
                </button>
            </form>
        </div>

        <p class="text-center text-xs text-slate-500 mt-5">
            Penulis baru belum punya akun?
            <a href="{{ route('register') }}" class="text-indigo-600 font-semibold hover:underline">Daftar di sini</a>
        </p>
    </div>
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
