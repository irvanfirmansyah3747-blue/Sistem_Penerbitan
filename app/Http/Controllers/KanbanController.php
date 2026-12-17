<?php

namespace App\Http\Controllers;

use App\Models\BerkasNaskah;
use App\Models\Naskah;
use App\Models\RiwayatTahapan;
use App\Models\Tahapan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KanbanController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $tahapanList = Tahapan::orderBy('urutan')->with(['naskah' => function ($query) use ($q) {
            $query->with(['penulis', 'berkas'])->orderBy('urutan_kartu');
            if ($q !== '') {
                $query->where(function ($sub) use ($q) {
                    $sub->where('kode_naskah', 'like', "%{$q}%")
                        ->orWhere('judul_naskah', 'like', "%{$q}%")
                        ->orWhereHas('penulis', fn ($u) => $u->where('nama_lengkap', 'like', "%{$q}%"));
                });
            }
        }])->get();

        $totalNaskah = $tahapanList->sum(fn ($t) => $t->naskah->count());

        return view('penerbit.kanban', compact('tahapanList', 'q', 'totalNaskah'));
    }

    public function show(Naskah $naskah)
    {
        $naskah->load(['penulis', 'tahapan', 'berkas', 'riwayat.tahapan', 'riwayat.pelaku']);

        return response()->json([
            'id_naskah' => $naskah->id_naskah,
            'kode_naskah' => $naskah->kode_naskah,
            'judul_naskah' => $naskah->judul_naskah,
            'catatan_penerbit' => $naskah->catatan_penerbit,
            'tahapan_id' => $naskah->tahapan_id,
            'nama_tahapan' => $naskah->tahapan->nama_tahapan,
            'penulis' => $naskah->penulis->nama_lengkap,
            'no_hp' => $naskah->penulis->no_hp,
            'berkas' => $naskah->berkas->map(fn ($b) => [
                'id_berkas_naskah' => $b->id_berkas_naskah,
                'jenis_berkas' => $b->jenis_berkas,
                'label_jenis' => $b->label_jenis,
                'kategori' => $b->isBerkasPenulis() ? 'Syarat Awal' : 'Hasil Penerbit',
                'nama_file_asli' => $b->nama_file_asli,
                'created_at' => $b->created_at?->format('d M Y H:i'),
                'download_url' => route('berkas.download', $b->id_berkas_naskah),
            ]),
            'riwayat' => $naskah->riwayat->map(fn ($r) => [
                'tahapan' => $r->tahapan->nama_tahapan ?? '-',
                'pelaku' => $r->pelaku->nama_lengkap ?? '-',
                'catatan_aktivitas' => $r->catatan_aktivitas,
                'created_at' => $r->created_at?->format('d M Y H:i'),
            ]),
        ]);
    }

    public function move(Request $request, Naskah $naskah)
    {
        $data = $request->validate([
            'tahapan_id' => ['required', 'integer', 'exists:tahapan,id_tahapan'],
            'urutan_kartu' => ['nullable', 'integer', 'min:1'],
            'ordered_ids' => ['nullable', 'array'],
            'ordered_ids.*' => ['integer'],
            'catatan_penerbit' => ['nullable', 'string'],
            'catatan_aktivitas' => ['nullable', 'string', 'max:500'],
        ]);

        $targetTahap = Tahapan::findOrFail($data['tahapan_id']);
        $user = Auth::user();
        $oldTahapId = $naskah->tahapan_id;

        DB::transaction(function () use ($data, $naskah, $targetTahap, $user, $oldTahapId) {
            $aktivitas = !empty($data['catatan_aktivitas'])
                ? $data['catatan_aktivitas']
                : "Naskah dipindahkan ke tahap {$targetTahap->nama_tahapan}";

            try {
                // Set session variable untuk MySQL Trigger trg_naskah_after_update_tahapan
                DB::statement('SET @log_user_id = ?, @log_aktivitas = ?', [$user->id_users, $aktivitas]);

                $defaultUrutan = ($oldTahapId !== $targetTahap->id_tahapan && empty($data['urutan_kartu']))
                    ? ((Naskah::where('tahapan_id', $targetTahap->id_tahapan)->max('urutan_kartu') ?? 0) + 1)
                    : ($data['urutan_kartu'] ?? $naskah->urutan_kartu);

                $updateFields = [
                    'tahapan_id' => $targetTahap->id_tahapan,
                    'urutan_kartu' => $defaultUrutan,
                ];

                if (array_key_exists('catatan_penerbit', $data)) {
                    $updateFields['catatan_penerbit'] = $data['catatan_penerbit'];
                }

                $naskah->update($updateFields);

                // Fallback untuk database tanpa dukungan MySQL Trigger (seperti TiDB Cloud)
                if ($oldTahapId !== $targetTahap->id_tahapan) {
                    $hasTrigger = false;
                    try {
                        $hasTrigger = !empty(DB::select("SHOW TRIGGERS WHERE `Trigger` = 'trg_naskah_after_update_tahapan'"));
                    } catch (\Throwable $e) {
                        $hasTrigger = false;
                    }

                    if (!$hasTrigger) {
                        RiwayatTahapan::create([
                            'naskah_id' => $naskah->id_naskah,
                            'tahapan_id' => $targetTahap->id_tahapan,
                            'user_id' => $user->id_users,
                            'catatan_aktivitas' => $aktivitas,
                            'created_at' => now(),
                        ]);
                    }
                }

                // Sinkronkan urutan seluruh kartu di kolom tujuan jika dikirim dari Drag & Drop
                if (!empty($data['ordered_ids'])) {
                    foreach (array_values($data['ordered_ids']) as $idx => $idKartu) {
                        Naskah::where('id_naskah', $idKartu)
                            ->where('tahapan_id', $targetTahap->id_tahapan)
                            ->update(['urutan_kartu' => $idx + 1]);
                    }
                }

                // Rapikan kembali urutan di kolom asal bila kartu berpindah kolom
                if ($oldTahapId !== $targetTahap->id_tahapan) {
                    $sisaAsal = Naskah::where('tahapan_id', $oldTahapId)
                        ->orderBy('urutan_kartu')
                        ->pluck('id_naskah');
                    foreach ($sisaAsal as $idx => $idKartu) {
                        Naskah::where('id_naskah', $idKartu)->update(['urutan_kartu' => $idx + 1]);
                    }
                }
            } finally {
                DB::statement('SET @log_user_id = NULL, @log_aktivitas = NULL');
            }
        });

        if ($request->expectsJson()) {
            return response()->json(['status' => 'ok', 'message' => 'Tahapan naskah diperbarui.']);
        }

        return back()->with('success', "Naskah {$naskah->kode_naskah} dipindahkan ke {$targetTahap->nama_tahapan}.");
    }

    public function uploadBerkas(Request $request, Naskah $naskah)
    {
        $data = $request->validate([
            'jenis_berkas' => ['required', 'in:hasil_editing,hasil_layout,label_isbn,desain_sampul'],
            'file' => ['required', 'file', 'mimes:doc,docx,pdf,png,jpg,jpeg', 'max:20480'],
        ]);

        $file = $request->file('file');
        $path = $file->store("naskah/{$naskah->kode_naskah}", 'local');

        BerkasNaskah::create([
            'naskah_id' => $naskah->id_naskah,
            'uploaded_by' => Auth::id(),
            'tahapan_id' => $naskah->tahapan_id,
            'jenis_berkas' => $data['jenis_berkas'],
            'nama_file_asli' => $file->getClientOriginalName(),
            'path_file' => $path,
            'created_at' => now(),
        ]);

        return back()->with('success', "Berkas {$data['jenis_berkas']} berhasil diunggah.");
    }
}
