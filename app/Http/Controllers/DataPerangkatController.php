<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Perangkat;
use App\Exports\PerangkatExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;

class DataPerangkatController extends Controller
{
    public function index(Request $request)
    {
        $query = Perangkat::query();

        // Filter berdasarkan Pencarian SN
        if ($request->filled('sn')) {
            $query->where('sn', 'like', '%' . $request->sn . '%');
        }

        // Filter berdasarkan Jenis Perangkat
        if ($request->filled('jenis_perangkat')) {
            $query->where('jenis_perangkat', $request->jenis_perangkat);
        }

        // Filter berdasarkan Merek Perangkat
        if ($request->filled('merek_perangkat')) {
            $query->where('merek_perangkat', $request->merek_perangkat);
        }

        // KODE FINAL: Eksekusi query menggunakan Eager Loading relasi userUpdate
        $perangkat = $query->with('userUpdate')
            ->orderBy('tanggal_update', 'desc')
            ->get();

        // Mengambil daftar jenis perangkat secara dinamis untuk opsi combobox
        $jenis = Perangkat::select('jenis_perangkat')
                    ->distinct()
                    ->orderBy('jenis_perangkat')
                    ->pluck('jenis_perangkat');

        // Mengambil daftar merek perangkat secara dinamis untuk opsi combobox
        $merk = Perangkat::select('merek_perangkat')
                    ->distinct()
                    ->orderBy('merek_perangkat')
                    ->pluck('merek_perangkat');

        // Mengirimkan seluruh variabel ke halaman blade data-perangkat
        return view('data-perangkat', compact(
            'perangkat',
            'jenis',
            'merk'
        ));
    }

    public function update(Request $request, $no)
    {

        $request->validate([
            'sn' => 'required',
            'inet' => 'required',
        ]);

        // PERBAIKAN: Mencari data perangkat berdasarkan primary key $no
        $perangkat = Perangkat::findOrFail($no);

        // Melakukan update data sekaligus menyimpan user_id log in dengan Auth::id()
        $perangkat->update([
            'tanggal_update'  => $request->tanggal_update,
            'inet'            => $request->inet,
            'sn'              => $request->sn,
            'jenis_perangkat' => $request->jenis_perangkat,
            'merek_perangkat' => $request->merek_perangkat,
            'status'          => $request->status,
            'nama_cs'         => $request->nama_cs,
            'alasan'          => $request->alasan,
            'sub_alasan'      => $request->sub_alasan,
            'alasan_caps'     => $request->alasan_caps,
            'order_id'        => $request->order_id,
            'updated_by'      => Auth::user()->username,
        ]);

        return redirect()->route('data-perangkat')->with('success', 'Data perangkat berhasil diperbarui!');
    }

    public function export()
    {
        return Excel::download(
            new PerangkatExport,
            'Data-Perangkat.xlsx'
        );
    }
}