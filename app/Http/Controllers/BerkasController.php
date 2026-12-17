<?php

namespace App\Http\Controllers;

use App\Models\BerkasNaskah;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BerkasController extends Controller
{
    public function downloadTemplateSurat()
    {
        $path = resource_path('templates/Template_Surat_Keaslian_Karya_NGN.doc');
        if (!file_exists($path)) {
            $path = storage_path('app/templates/Template_Surat_Keaslian_Karya_NGN.doc');
        }
        if (!file_exists($path)) {
            abort(404, 'Template surat keaslian karya tidak ditemukan.');
        }

        return response()->download($path, 'Template_Surat_Keaslian_Karya_NGN.doc');
    }

    public function download(BerkasNaskah $berkas)
    {
        $user = Auth::user();
        $berkas->load('naskah');

        if (!$user->isPenerbit() && $berkas->naskah->user_id !== $user->id_users) {
            abort(403, 'Anda tidak memiliki akses ke berkas ini.');
        }

        if (Storage::disk('local')->exists($berkas->path_file)) {
            return Storage::disk('local')->download($berkas->path_file, $berkas->nama_file_asli);
        }

        // Fallback aman untuk lingkungan serverless (seperti Vercel /tmp) bila berkas sampel ter-reset saat cold start
        if (env('VERCEL')) {
            $content = "<html><body><h2>PT. Nafal Global Nusantara — Arsip Dokumen Naskah</h2>"
                . "<p><strong>Kode Naskah:</strong> {$berkas->naskah->kode_naskah}</p>"
                . "<p><strong>Judul Naskah:</strong> {$berkas->naskah->judul_naskah}</p>"
                . "<p><strong>Jenis Dokumen:</strong> {$berkas->label_jenis}</p>"
                . "<p><strong>Nama Berkas:</strong> {$berkas->nama_file_asli}</p></body></html>";

            return response()->streamDownload(function () use ($content) {
                echo $content;
            }, $berkas->nama_file_asli);
        }

        abort(404, 'File tidak ditemukan di penyimpanan.');
    }

    public function destroy(BerkasNaskah $berkas)
    {
        $user = Auth::user();
        $berkas->load('naskah');

        if (!$user->isPenerbit() && $berkas->uploaded_by !== $user->id_users) {
            abort(403, 'Anda tidak memiliki hak untuk menghapus berkas ini.');
        }

        if (Storage::disk('local')->exists($berkas->path_file)) {
            Storage::disk('local')->delete($berkas->path_file);
        }

        $nama = $berkas->nama_file_asli;
        $berkas->delete();

        return back()->with('success', "Berkas '{$nama}' berhasil dihapus.");
    }
}
