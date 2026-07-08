<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Perangkat;

class KelolaDataController extends Controller
{
    /**
     * Memetakan nama tab ke nama kolom database & label title secara dinamis.
     */
    private function getColumnMapping($tab)
    {
        return match ($tab) {
            'merk'                  => ['merek_perangkat', 'Merk'],
            'namacs', 'nama-cs'     => ['nama_cs', 'Nama CS'],
            'alasan'                => ['alasan', 'Alasan'],
            'subalasan', 'sub-alasan'=> ['sub_alasan', 'Sub Alasan'],
            default                 => ['jenis_perangkat', 'Jenis']
        };
    }

    /**
     * Menampilkan data unik berdasarkan kolom di tabel Perangkat.
     */
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'jenis');
        [$column, $title] = $this->getColumnMapping($tab);

        if ($tab === 'namacs') $tab = 'nama-cs';
        if ($tab === 'subalasan') $tab = 'sub-alasan';

        // Mengambil data master asli (menyaring string yang mengandung pola dummy system 'MASTER-')
        $data = Perangkat::select("$column as nama", "$column as id")
            ->whereNotNull($column)
            ->where($column, '!=', '')
            ->where($column, '!=', '-')
            ->where($column, 'not like', 'MASTER-%')
            ->distinct()
            ->orderBy($column)
            ->get();

        return view('kelola-data', compact('data', 'tab', 'title'));
    }

    /**
     * Menyimpan data master baru ke dalam baris tabel Perangkat.
     */
    public function store(Request $request, $tab)
    {
        $request->validate([
            'nama' => 'required|string|max:255'
        ]);

        [$column, $title] = $this->getColumnMapping($tab);

        // PERBAIKAN UTAMA: Menggunakan timestamp unik time() pada kolom 'inet' dan 'sn'
        // Langkah ini menghindari error "Duplicate entry '-' for key 'PRIMARY'" pada database Anda
        $uniqueKey = 'MASTER-' . time() . '-' . rand(100, 999);

        Perangkat::create([
            $column            => $request->nama,
            'inet'             => $uniqueKey, 
            'sn'               => $uniqueKey,
            'jenis_perangkat'  => $tab === 'jenis' ? $request->nama : 'MASTER-SYSTEM',
            'merek_perangkat'  => $tab === 'merk' ? $request->nama : 'MASTER-SYSTEM',
            'nama_cs'          => $tab === 'namacs' || $tab === 'nama-cs' ? $request->nama : 'Sistem Master',
            'status'           => 'OK',
            'alasan'           => $tab === 'alasan' ? $request->nama : 'Tidak Digunakan',
            'sub_alasan'       => $tab === 'subalasan' || $tab === 'sub-alasan' ? $request->nama : 'Mengurangi jumlah sambungan indihome',
            'tanggal_update'   => now(),
            'updated_by'       => auth()->user()->username ?? 'admin'
        ]);

        $redirectTab = in_array($tab, ['namacs', 'nama-cs']) ? 'nama-cs' : (in_array($tab, ['subalasan', 'sub-alasan']) ? 'sub-alasan' : $tab);

        return redirect()->route('kelola-data.index', ['tab' => $redirectTab])
                         ->with('success', "Data $title baru berhasil disimpan.");
    }

    /**
     * Memperbarui semua baris string lama ($id) dengan nilai string baru di tabel Perangkat.
     */
    public function update(Request $request, $tab, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255'
        ]);

        [$column, $title] = $this->getColumnMapping($tab);

        $updatedCount = Perangkat::where($column, $id)->update([
            $column => $request->nama
        ]);

        $redirectTab = in_array($tab, ['namacs', 'nama-cs']) ? 'nama-cs' : (in_array($tab, ['subalasan', 'sub-alasan']) ? 'sub-alasan' : $tab);

        return redirect()->route('kelola-data.index', ['tab' => $redirectTab])
                         ->with('success', "Data $title berhasil diperbarui ($updatedCount baris diubah).");
    }

    /**
     * Menghapus seluruh record di tabel Perangkat yang memiliki nilai string tersebut.
     */
    public function destroy($tab, $id)
    {
        [$column, $title] = $this->getColumnMapping($tab);

        $deletedCount = Perangkat::where($column, $id)->delete();

        $redirectTab = in_array($tab, ['namacs', 'nama-cs']) ? 'nama-cs' : (in_array($tab, ['subalasan', 'sub-alasan']) ? 'sub-alasan' : $tab);

        if ($deletedCount > 0) {
            return redirect()->route('kelola-data.index', ['tab' => $redirectTab])
                             ->with('success', "Data $title sebanyak $deletedCount baris berhasil dihapus dari database!");
        }

        return redirect()->back()->with('error', 'Data gagal dihapus atau tidak ditemukan.');
    }
}