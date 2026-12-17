<?php

namespace App\Http\Controllers;

use App\Models\RiwayatTahapan;
use App\Models\Tahapan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return Auth::user()->isPenerbit()
                ? redirect()->route('penerbit.kanban')
                : redirect()->route('penulis.dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'no_hp' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return Auth::user()->isPenerbit()
                ? redirect()->route('penerbit.kanban')
                : redirect()->route('penulis.dashboard');
        }

        return back()->withErrors([
            'no_hp' => 'Nomor HP atau password tidak sesuai.',
        ])->onlyInput('no_hp');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'string', 'max:20', 'unique:users,no_hp'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'nama_lengkap' => $data['nama_lengkap'],
            'no_hp' => $data['no_hp'],
            'password' => $data['password'],
            'role' => 'penulis',
        ]);

        Auth::login($user);

        return redirect()->route('penulis.dashboard')
            ->with('success', 'Akun penulis berhasil didaftarkan.');
    }

    public function track(Request $request)
    {
        $kode = strtoupper(trim((string) $request->query('kode', '')));
        $tahapanList = Tahapan::orderBy('urutan')->get();
        $hasil = null;
        $riwayat = collect();

        if ($kode !== '') {
            $hasil = DB::table('v_monitoring_naskah')
                ->where('kode_naskah', $kode)
                ->first();

            if ($hasil) {
                $riwayat = RiwayatTahapan::with('tahapan')
                    ->where('naskah_id', $hasil->id_naskah)
                    ->orderByDesc('created_at')
                    ->get();
            }
        }

        return view('auth.track', compact('kode', 'tahapanList', 'hasil', 'riwayat'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
