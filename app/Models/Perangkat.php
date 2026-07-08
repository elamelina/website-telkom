<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
// TAMBAHAN: Import model KelolaData (atau model Jenis Anda jika namanya berbeda)
use App\Models\KelolaData;

class Perangkat extends Model
{
    protected $table = 'perangkat';

    // PERBAIKAN WAJIB: Mengubah primary key bawaan Laravel dari 'id' menjadi 'no'
    protected $primaryKey = 'no';

    // Mengatur agar primary key 'no' diperlakukan sebagai auto-incrementing
    public $incrementing = true;

    protected $keyType = 'int';

    protected $fillable = [
        'inet',
        'sn',
        'jenis_perangkat',
        'merek_perangkat',
        'status',
        'nama_cs',
        'cek_cs',       
        'cek_bo',       
        'inputan',      
        'tanggal_update', 
        'alasan',
        'sub_alasan',
        'alasan_caps',
        'order_id',
        'updated_by' 
    ];

    public function userUpdate()
    {
        return $this->belongsTo(User::class, 'updated_by', 'username');
    }

    public function jenis()
    {
        // Parameter: NamaModel, Foreign_Key_Tabel_Ini, Owner_Key_Tabel_Tujuan
        return $this->belongsTo(KelolaData::class, 'jenis_perangkat', 'nama_jenis');
    }

    public function merk()
    {
        // Parameter: NamaModel, Foreign_Key_Tabel_Ini, Owner_Key_Tabel_Tujuan
        return $this->belongsTo(KelolaData::class, 'merek_perangkat', 'nama_merk');
    }

    public function alasan()
    {
        // Parameter: NamaModel, Foreign_Key_Tabel_Ini, Owner_Key_Tabel_Tujuan
        return $this->belongsTo(KelolaData::class, 'alasan', 'nama_alasan');
    }

    public function namaCs()
    {
        // Parameter: NamaModel, Foreign_Key_Tabel_Ini, Owner_Key_Tabel_Tujuan
        return $this->belongsTo(KelolaData::class, 'nama_cs', 'nama_cs');
    }

    public function subAlasan()
    {
        // Parameter: NamaModel, Foreign_Key_Tabel_Ini, Owner_Key_Tabel_Tujuan
        return $this->belongsTo(KelolaData::class, 'sub_alasan', 'sub_alasan');
    }
}