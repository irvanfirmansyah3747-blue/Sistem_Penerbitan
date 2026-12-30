<?php

namespace App\Http\Controllers;

use App\Models\BerkasNaskah;
use App\Models\Naskah;
use App\Models\RiwayatTahapan;
use App\Models\Tahapan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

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

        // Jejak naskah yang sudah melewati tiap kolom tahapan (untuk ditampilkan di kolom yang sedang kosong)
        $riwayatLewat = RiwayatTahapan::with(['naskah.tahapan'])
            ->orderByDesc('created_at')
            ->get()
            ->filter(fn ($r) => $r->naskah && $r->naskah->tahapan_id !== $r->tahapan_id)
            ->groupBy('tahapan_id')
            ->map(fn ($items) => $items->unique('naskah_id')->take(3));

        return view('penerbit.kanban', compact('tahapanList', 'q', 'totalNaskah', 'riwayatLewat'));
    }

    public function show(Naskah $naskah)
    {
        $naskah->load(['penulis', 'tahapan', 'berkas', 'riwayat.tahapan', 'riwayat.pelaku']);

        return response()->json([
            'id_naskah' => $naskah->id_naskah,
            'kode_naskah' => $naskah->kode_naskah,
            'judul_naskah' => $naskah->judul_naskah,
            'catatan_penerbit' => $naskah->catatan_penerbit,
            'status_revisi' => $naskah->status_revisi,
            'catatan_revisi' => $naskah->catatan_revisi,
            'tahapan_id' => $naskah->tahapan_id,
            'nama_tahapan' => $naskah->tahapan->nama_tahapan,
            'penulis' => $naskah->penulis->nama_lengkap,
            'no_hp' => $naskah->penulis->no_hp,
            'berkas' => $naskah->berkas->map(fn ($b) => [
                'id_berkas_naskah' => $b->id_berkas_naskah,
                'jenis_berkas' => $b->jenis_berkas,
                'label_jenis' => $b->label_jenis,
                'kategori' => $b->jenis_berkas === 'revisi_penulis'
                    ? 'Revisi Penulis'
                    : ($b->isBerkasPenulis() ? 'Syarat Awal' : 'Hasil Penerbit'),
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

        $currentTahap = Tahapan::findOrFail($naskah->tahapan_id);
        $targetTahap = Tahapan::findOrFail($data['tahapan_id']);
        $user = Auth::user();
        $oldTahapId = $naskah->tahapan_id;

        if ($naskah->sedangRevisi() && $targetTahap->id_tahapan !== $currentTahap->id_tahapan) {
            $msg = 'Naskah sedang direvisi. Selesaikan revisi terlebih dahulu sebelum memindahkan tahap.';
            if ($request->expectsJson()) {
                return response()->json(['status' => 'error', 'message' => $msg], 422);
            }

            return back()->withErrors(['tahapan_id' => $msg]);
        }

        if ($targetTahap->urutan < $currentTahap->urutan) {
            $msg = 'Proses Kanban tidak dapat dimundurkan ke tahap sebelumnya.';
            if ($request->expectsJson()) {
                return response()->json(['status' => 'error', 'message' => $msg], 422);
            }

            return back()->withErrors(['tahapan_id' => $msg]);
        }

        $isMySql = in_array(DB::connection()->getDriverName(), ['mysql', 'mariadb'], true);

        DB::transaction(function () use ($data, $naskah, $targetTahap, $user, $oldTahapId, $isMySql) {
            $aktivitas = !empty($data['catatan_aktivitas'])
                ? $data['catatan_aktivitas']
                : "Naskah dipindahkan ke tahap {$targetTahap->nama_tahapan}";

            try {
                // Set session variable untuk MySQL Trigger trg_naskah_after_update_tahapan
                if ($isMySql) {
                    DB::statement('SET @log_user_id = ?, @log_aktivitas = ?', [$user->id_users, $aktivitas]);
                }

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

                // Fallback untuk database tanpa dukungan MySQL Trigger (seperti TiDB Cloud / SQLite)
                if ($oldTahapId !== $targetTahap->id_tahapan) {
                    $hasTrigger = false;
                    if ($isMySql) {
                        try {
                            $hasTrigger = !empty(DB::select("SHOW TRIGGERS WHERE `Trigger` = 'trg_naskah_after_update_tahapan'"));
                        } catch (\Throwable $e) {
                            $hasTrigger = false;
                        }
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
                if ($isMySql) {
                    DB::statement('SET @log_user_id = NULL, @log_aktivitas = NULL');
                }
            }
        });

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'ok',
                'kode_naskah' => $naskah->kode_naskah,
                'nama_tahapan' => $targetTahap->nama_tahapan,
                'message' => "Naskah {$naskah->kode_naskah} dipindahkan ke {$targetTahap->nama_tahapan}.",
            ]);
        }

        return back()->with('success', "Naskah {$naskah->kode_naskah} dipindahkan ke {$targetTahap->nama_tahapan}.");
    }

    public function updateCatatan(Request $request, Naskah $naskah)
    {
        $data = $request->validate([
            'catatan_penerbit' => ['nullable', 'string', 'max:2000'],
        ]);

        $naskah->update([
            'catatan_penerbit' => $data['catatan_penerbit'] ?? null,
        ]);

        return back()->with('success', "Catatan penerbit untuk naskah {$naskah->kode_naskah} berhasil disimpan.");
    }

    /**
     * Langkah 1: penerbit meminta revisi. Kartu TIDAK mundur, hanya diberi penanda.
     */
    public function mintaRevisi(Request $request, Naskah $naskah)
    {
        $data = $request->validateWithBag('revisi', [
            'alasan_revisi' => ['required', 'string', 'max:500'],
        ]);

        if ($naskah->sedangRevisi()) {
            return back()->with('error', 'Naskah ini masih dalam proses revisi.');
        }

        DB::transaction(function () use ($naskah, $data) {
            $naskah->update([
                'status_revisi' => 'diminta',
                'catatan_revisi' => $data['alasan_revisi'],
            ]);

            RiwayatTahapan::create([
                'naskah_id' => $naskah->id_naskah,
                'tahapan_id' => $naskah->tahapan_id,
                'user_id' => Auth::id(),
                'catatan_aktivitas' => 'Revisi diminta: ' . $data['alasan_revisi'],
                'created_at' => now(),
            ]);
        });

        return back()->with('success', "Revisi untuk naskah {$naskah->kode_naskah} diminta. Menunggu berkas dari penulis.");
    }

    /**
     * Langkah 3: penerbit menutup revisi setelah memeriksa berkas perbaikan.
     */
    public function selesaiRevisi(Naskah $naskah)
    {
        if (!$naskah->sedangRevisi()) {
            return back()->with('error', 'Naskah ini tidak sedang direvisi.');
        }

        DB::transaction(function () use ($naskah) {
            $naskah->update([
                'status_revisi' => null,
                'catatan_revisi' => null,
            ]);

            RiwayatTahapan::create([
                'naskah_id' => $naskah->id_naskah,
                'tahapan_id' => $naskah->tahapan_id,
                'user_id' => Auth::id(),
                'catatan_aktivitas' => 'Revisi selesai, naskah dilanjutkan kembali',
                'created_at' => now(),
            ]);
        });

        return back()->with('success', "Revisi naskah {$naskah->kode_naskah} selesai.");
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

        $label = BerkasNaskah::JENIS_LABELS[$data['jenis_berkas']] ?? $data['jenis_berkas'];

        return back()->with('success', "Dokumen '{$label}' berhasil diunggah.");
    }

    public function destroy(Naskah $naskah)
    {
        $kode = $naskah->kode_naskah;
        $tahapId = $naskah->tahapan_id;

        if (Storage::disk('local')->exists("naskah/{$kode}")) {
            Storage::disk('local')->deleteDirectory("naskah/{$kode}");
        }

        DB::transaction(function () use ($naskah, $tahapId) {
            // Menghapus naskah otomatis memicu ON DELETE CASCADE pada berkas_naskah dan riwayat_tahapan
            $naskah->delete();

            $sisa = Naskah::where('tahapan_id', $tahapId)->orderBy('urutan_kartu')->pluck('id_naskah');
            foreach ($sisa as $idx => $idKartu) {
                Naskah::where('id_naskah', $idKartu)->update(['urutan_kartu' => $idx + 1]);
            }
        });

        return back()->with('success', "Naskah {$kode} beserta seluruh berkas dan riwayatnya berhasil dihapus.");
    }
}
