@extends('layouts.app')

@section('title', 'Daftar Akun Penulis — PT. Nafal Global Nusantara')

@section('content')
<div class="flex-1 flex items-center justify-center p-6">
    <div class="w-full max-w-[420px]">
        <div class="text-center mb-7">
            <div class="w-12 h-12 rounded-2xl bg-indigo-600 text-white font-extrabold text-lg flex items-center justify-center mx-auto shadow-md shadow-indigo-200 mb-3">
                N
            </div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Daftar Akun Penulis</h1>
            <p class="text-xs text-slate-500 mt-1">Ajukan naskah buku dan pantau tahapan penerbitan secara mandiri</p>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl shadow-sm p-7">
            @if ($errors->any())
                <div class="mb-4 bg-rose-50 border border-rose-200 text-rose-700 px-3.5 py-2.5 rounded-xl text-xs font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap &amp; Gelar</label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required
                        placeholder="Contoh: Dr. Budi Santoso, M.Pd."
                        class="w-full px-3.5 py-2.5 bg-slate-50 focus:bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nomor HP / WhatsApp</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp') }}" required
                        placeholder="Contoh: 081298765432"
                        class="w-full px-3.5 py-2.5 bg-slate-50 focus:bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
                    <input type="password" name="password" required
                        placeholder="Minimal 6 karakter"
                        class="w-full px-3.5 py-2.5 bg-slate-50 focus:bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Ulangi Kata Sandi</label>
                    <input type="password" name="password_confirmation" required
                        placeholder="Ketik ulang kata sandi"
                        class="w-full px-3.5 py-2.5 bg-slate-50 focus:bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 transition">
                </div>
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 rounded-xl text-sm shadow-sm shadow-indigo-200 transition">
                    Buat Akun Penulis
                </button>
            </form>
        </div>

        <p class="text-center text-xs text-slate-500 mt-5">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-indigo-600 font-semibold hover:underline">Kembali ke halaman masuk</a>
        </p>
    </div>
</div>
@endsection
