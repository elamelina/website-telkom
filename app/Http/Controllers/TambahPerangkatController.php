<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Perangkat;
use Illuminate\Support\Facades\Auth; 

class TambahPerangkatController extends Controller
{
    public function index()
    {
        // 1. Mengambil data JENIS unik
        $data_jenis = Perangkat::select('jenis_perangkat')
                                ->distinct()
                                ->whereNotNull('jenis_perangkat')
                                ->where('jenis_perangkat', '!=', '')
                                ->where('jenis_perangkat', '!=', '-')
                                ->where('jenis_perangkat', 'not like', 'MASTER-%')
                                ->get()
                                ->map(function ($item) {
                                    return (object) ['nama_jenis' => $item->jenis_perangkat];
                                });

        // 2. Mengambil data MERK unik
        $data_merk = Perangkat::select('merek_perangkat')
                                ->distinct()
                                ->whereNotNull('merek_perangkat')
                                ->where('merek_perangkat', '!=', '')
                                ->where('merek_perangkat', '!=', '-')
                                ->where('merek_perangkat', 'not like', 'MASTER-%')
                                ->get()
                                ->map(function ($item) {
                                    return (object) ['nama_merk' => $item->merek_perangkat];
                                });

        // 3. Mengambil data NAMA CS unik
        $data_namacs = Perangkat::select('nama_cs')
                                ->distinct()
                                ->whereNotNull('nama_cs')
                                ->where('nama_cs', '!=', '')
                                ->where('nama_cs', '!=', '-')
                                ->where('nama_cs', 'not like', 'MASTER-%')
                                ->get()
                                ->map(function ($item) {
                                    return (object) ['nama_cs' => $item->nama_cs];
                                });

        // 4. Mengambil data ALASAN unik
        $data_alasan = Perangkat::select('alasan')
                                ->distinct()
                                ->whereNotNull('alasan')
                                ->where('alasan', '!=', '')
                                ->where('alasan', '!=', '-')
                                ->where('alasan', 'not like', 'MASTER-%')
                                ->get()
                                ->map(function ($item) {
                                    return (object) ['nama_alasan' => $item->alasan];
                                });

        // 5. Mengambil data SUB-ALASAN unik
        $data_sub_alasan = Perangkat::select('sub_alasan')
                                    ->distinct()
                                    ->whereNotNull('sub_alasan')
                                    ->where('sub_alasan', '!=', '')
                                    ->where('sub_alasan', '!=', '-')
                                    ->where('sub_alasan', 'not like', 'MASTER-%')
                                    ->get()
                                    ->map(function ($item) {
                                        return (object) ['sub_alasan' => $item->sub_alasan];
                                    });

        // Mengirim seluruh data master ke view tambah-perangkat
        return view('tambah-perangkat', compact(
            'data_jenis', 
            'data_merk', 
            'data_namacs', 
            'data_alasan', 
            'data_sub_alasan'
        ));
    }

    public function store(Request $request)
    {
        // 1. Validasi Data
        $request->validate([
            'inet' => 'required',
            'sn' => 'required',
            'jenis_perangkat' => 'required',
            'nama_cs' => 'required'
        ]);

        // 2. Simpan Data ke Database (Mencatat username pada updated_by)
        Perangkat::create([
            'inet' => $request->inet,
            'sn' => $request->sn,
            'jenis_perangkat' => $request->jenis_perangkat,
            'merek_perangkat' => $request->merek_perangkat,
            'tanggal_update'  => now(),
            'nama_cs' => $request->nama_cs,
            'status' => $request->status,
            'alasan' => $request->alasan,
            'sub_alasan' => $request->sub_alasan,
            'alasan_caps' => $request->alasan_caps,
            'order_id' => $request->order_id,
            'updated_by' => Auth::user()->username, 
        ]);

        // 3. Dialihkan ke halaman Data Perangkat dengan Flash Message sukses
        return redirect()
            ->route('data-perangkat')
            ->with('success', 'Data perangkat berhasil ditambahkan');
    }

    /**
     * Menampilkan halaman edit data perangkat berdasarkan kolom 'no'
     */
    public function edit($no)
    {
        $perangkat = Perangkat::where('no', $no)->firstOrFail();
        
        // 1. Ambil data jenis unik untuk form edit
        $data_jenis = Perangkat::select('jenis_perangkat')
                                ->distinct()
                                ->whereNotNull('jenis_perangkat')
                                ->where('jenis_perangkat', '!=', '')
                                ->where('jenis_perangkat', '!=', '-')
                                ->where('jenis_perangkat', 'not like', 'MASTER-%')
                                ->get()
                                ->map(function ($item) {
                                    return (object) ['nama_jenis' => $item->jenis_perangkat];
                                });

        // 2. Ambil data merk unik untuk form edit
        $data_merk = Perangkat::select('merek_perangkat')
                                ->distinct()
                                ->whereNotNull('merek_perangkat')
                                ->where('merek_perangkat', '!=', '')
                                ->where('merek_perangkat', '!=', '-')
                                ->where('merek_perangkat', 'not like', 'MASTER-%')
                                ->get()
                                ->map(function ($item) {
                                    return (object) ['nama_merk' => $item->merek_perangkat];
                                });

        // 3. Ambil data nama cs unik untuk form edit
        $data_namacs = Perangkat::select('nama_cs')
                                ->distinct()
                                ->whereNotNull('nama_cs')
                                ->where('nama_cs', '!=', '')
                                ->where('nama_cs', '!=', '-')
                                ->where('nama_cs', 'not like', 'MASTER-%')
                                ->get()
                                ->map(function ($item) {
                                    return (object) ['nama_cs' => $item->nama_cs];
                                });

        // 4. Ambil data alasan unik untuk form edit
        $data_alasan = Perangkat::select('alasan')
                                ->distinct()
                                ->whereNotNull('alasan')
                                ->where('alasan', '!=', '')
                                ->where('alasan', '!=', '-')
                                ->where('alasan', 'not like', 'MASTER-%')
                                ->get()
                                ->map(function ($item) {
                                    return (object) ['nama_alasan' => $item->alasan];
                                });

        // 5. Ambil data sub-alasan unik untuk form edit
        $data_sub_alasan = Perangkat::select('sub_alasan')
                                    ->distinct()
                                    ->whereNotNull('sub_alasan')
                                    ->where('sub_alasan', '!=', '')
                                    ->where('sub_alasan', '!=', '-')
                                    ->where('sub_alasan', 'not like', 'MASTER-%')
                                    ->get()
                                    ->map(function ($item) {
                                        return (object) ['sub_alasan' => $item->sub_alasan];
                                    });

        return view('edit-perangkat', compact(
            'perangkat', 
            'data_jenis', 
            'data_merk', 
            'data_namacs', 
            'data_alasan', 
            'data_sub_alasan'
        ));
    }

    /**
     * Memproses pembaruan data perangkat berdasarkan kolom 'no'
     */
    public function update(Request $request, $no)
    {
        $perangkat = Perangkat::where('no', $no)->firstOrFail();

        $perangkat->update([
            'inet'              => $request->inet,
            'sn'                => $request->sn,
            'jenis_perangkat'   => $request->jenis_perangkat,
            'merek_perangkat'   => $request->merek_perangkat,
            'tanggal_update'    => now(), 
            'status'            => $request->status,
            'nama_cs'           => $request->nama_cs,
            'cek_cs'            => $request->cek_cs,
            'cek_bo'            => $request->cek_bo,
            'inputan'           => $request->inputan,
            'alasan'            => $request->alasan,
            'sub_alasan'        => $request->sub_alasan,
            'alasan_caps'       => $request->alasan_caps,
            'order_id'          => $request->order_id,
            'updated_by'        => Auth::user()->username 
        ]);

        return redirect('/data-perangkat')
                ->with('success', 'Data berhasil diubah');
    }

    /**
     * Menghapus data perangkat dari database berdasarkan kolom 'no'
     */
    public function destroy($no)
    {
        $perangkat = Perangkat::where('no', $no)->firstOrFail();

        $perangkat->delete();

        return redirect('/data-perangkat')
                ->with('success', 'Data berhasil dihapus');
    }
}