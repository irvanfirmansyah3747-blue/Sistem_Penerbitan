<?php

namespace App\Http\Controllers;

use App\Models\BerkasNaskah;
use App\Models\Naskah;
use App\Models\RiwayatTahapan;
use App\Models\Tahapan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenulisController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $tahapanList = Tahapan::orderBy('urutan')->get();

        // Menggunakan Database View v_monitoring_naskah untuk daftar ringkas
        $daftarMonitoring = DB::table('v_monitoring_naskah')
            ->where('penulis_id', $user->id_users)
            ->orderByDesc('updated_at')
            ->get();

        $selectedId = $request->query('naskah') ?? ($daftarMonitoring->first()->id_naskah ?? null);
        $selectedNaskah = null;

        if ($selectedId) {
            $selectedNaskah = Naskah::with(['tahapan', 'berkas', 'riwayat.tahapan', 'riwayat.pelaku'])
                ->where('user_id', $user->id_users)
                ->where('id_naskah', $selectedId)
                ->first();
        }

        return view('penulis.dashboard', compact('user', 'tahapanList', 'daftarMonitoring', 'selectedNaskah'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul_naskah' => ['required', 'string', 'max:200'],
            'naskah_awal' => ['required', 'file', 'mimes:doc,docx,pdf', 'max:20480'],
            'surat_keaslian' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:20480'],
            'biografi_penulis' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:20480'],
        ]);

        $user = Auth::user();
        $tahapAwal = Tahapan::orderBy('urutan')->firstOrFail();

        $naskah = DB::transaction(function () use ($request, $user, $tahapAwal) {
            $nextNumber = (Naskah::max('id_naskah') ?? 0) + 1;
            $kodeNaskah = sprintf('NGN-%s-%03d', date('Y'), $nextNumber);

            $maxUrutan = Naskah::where('tahapan_id', $tahapAwal->id_tahapan)->max('urutan_kartu') ?? 0;

            $naskah = Naskah::create([
                'kode_naskah' => $kodeNaskah,
                'user_id' => $user->id_users,
                'tahapan_id' => $tahapAwal->id_tahapan,
                'judul_naskah' => $request->judul_naskah,
                'urutan_kartu' => $maxUrutan + 1,
            ]);

            $fileFields = [
                'naskah_awal',
                'surat_keaslian',
                'biografi_penulis',
            ];

            foreach ($fileFields as $jenis) {
                $file = $request->file($jenis);
                $path = $file->store("naskah/{$kodeNaskah}", 'local');

                BerkasNaskah::create([
                    'naskah_id' => $naskah->id_naskah,
                    'uploaded_by' => $user->id_users,
                    'tahapan_id' => $tahapAwal->id_tahapan,
                    'jenis_berkas' => $jenis,
                    'nama_file_asli' => $file->getClientOriginalName(),
                    'path_file' => $path,
                    'created_at' => now(),
                ]);
            }

            RiwayatTahapan::create([
                'naskah_id' => $naskah->id_naskah,
                'tahapan_id' => $tahapAwal->id_tahapan,
                'user_id' => $user->id_users,
                'catatan_aktivitas' => 'Penulis mengunggah naskah baru beserta 3 berkas syarat awal',
                'created_at' => now(),
            ]);

            return $naskah;
        });

        return redirect()->route('penulis.dashboard', ['naskah' => $naskah->id_naskah])
            ->with('success', "Naskah {$naskah->kode_naskah} berhasil diajukan!");
    }
}
