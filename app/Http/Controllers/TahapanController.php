<?php

namespace App\Http\Controllers;

use App\Models\Tahapan;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class TahapanController extends Controller
{
    public function index()
    {
        $tahapanList = Tahapan::withCount('naskah')->orderBy('urutan')->get();

        return view('penerbit.tahapan', compact('tahapanList'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_tahapan' => ['required', 'string', 'max:50'],
            'urutan' => ['required', 'integer', 'min:1'],
            'keterangan_status' => ['required', 'string', 'max:150'],
        ]);

        Tahapan::create($data);

        return back()->with('success', "Tahapan '{$data['nama_tahapan']}' berhasil ditambahkan.");
    }

    public function update(Request $request, Tahapan $tahapan)
    {
        $data = $request->validate([
            'nama_tahapan' => ['required', 'string', 'max:50'],
            'urutan' => ['required', 'integer', 'min:1'],
            'keterangan_status' => ['required', 'string', 'max:150'],
        ]);

        $tahapan->update($data);

        return back()->with('success', "Tahapan '{$tahapan->nama_tahapan}' berhasil diperbarui.");
    }

    public function destroy(Tahapan $tahapan)
    {
        try {
            $tahapan->delete();

            return back()->with('success', "Tahapan '{$tahapan->nama_tahapan}' berhasil dihapus.");
        } catch (QueryException $e) {
            return back()->withErrors([
                'tahapan' => "Tahapan '{$tahapan->nama_tahapan}' tidak dapat dihapus karena masih digunakan oleh naskah atau riwayat.",
            ]);
        }
    }
}
