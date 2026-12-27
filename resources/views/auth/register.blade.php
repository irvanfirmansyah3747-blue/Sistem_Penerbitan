@extends('layouts.app')

@section('title', 'Buat Akun Penulis — PT. Nafal Global Nusantara')

@section('content')
<div class="flex-1 flex items-center justify-center p-6 sm:p-12">
    <div class="w-full max-w-[420px]">
        <a href="{{ route('login') }}" class="inline-flex items-center gap-3 mb-10">
            <span class="w-10 h-10 rounded-lg bg-forest-800 text-gold-200 font-serif font-bold text-xl flex items-center justify-center">N</span>
            <span class="font-serif text-lg font-semibold text-forest-900">Nafal Global Nusantara</span>
        </a>

        <h1 class="font-serif text-[30px] leading-tight font-semibold text-forest-900">Buat akun penulis</h1>
        <p class="text-sm text-stone-500 mt-1.5 mb-8">Ajukan naskah dan pantau penerbitannya secara mandiri.</p>

        @if ($errors->any())
            <div class="mb-5 bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-lg text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('register.post') }}" class="space-y-5">
            @csrf
            <div>
                <label class="block text-[13px] font-semibold text-stone-700 mb-1.5">Nama lengkap &amp; gelar</label>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required placeholder="Dr. Budi Santoso, M.Pd."
                    class="w-full px-4 py-3 bg-white border border-line rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-forest-600/20 focus:border-forest-600 transition">
            </div>
            <div>
                <label class="block text-[13px] font-semibold text-stone-700 mb-1.5">Nomor HP / WhatsApp</label>
                <input type="text" name="no_hp" value="{{ old('no_hp') }}" required inputmode="tel" placeholder="081298765432"
                    class="w-full px-4 py-3 bg-white border border-line rounded-lg text-sm tabular-nums focus:outline-none focus:ring-2 focus:ring-forest-600/20 focus:border-forest-600 transition">
            </div>
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[13px] font-semibold text-stone-700 mb-1.5">Kata sandi</label>
                    <input type="password" name="password" required placeholder="Minimal 6 karakter"
                        class="w-full px-4 py-3 bg-white border border-line rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-forest-600/20 focus:border-forest-600 transition">
                </div>
                <div>
                    <label class="block text-[13px] font-semibold text-stone-700 mb-1.5">Ulangi kata sandi</label>
                    <input type="password" name="password_confirmation" required placeholder="Ketik ulang"
                        class="w-full px-4 py-3 bg-white border border-line rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-forest-600/20 focus:border-forest-600 transition">
                </div>
            </div>
            <button type="submit" class="w-full bg-forest-800 hover:bg-forest-900 text-white font-semibold py-3 rounded-lg text-sm transition">
                Buat akun
            </button>
        </form>

        <p class="text-sm text-stone-500 mt-5">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-forest-700 font-semibold hover:underline">Masuk</a>
        </p>
    </div>
</div>
@endsection
