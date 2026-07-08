<?php

namespace App\Exports;

use App\Models\Perangkat;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PerangkatExport implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles
{
    public function collection()
    {
        return Perangkat::select(
            'tanggal_update',
            'inet',
            'sn',
            'jenis_perangkat',
            'merek_perangkat',
            'status',
            'nama_cs',
            'alasan',
            'sub_alasan',
            'alasan_caps',
            'order_id'
        )->get();
    }

    public function headings(): array
    {
        return [
            'Tanggal Update',
            'INET',
            'SN',
            'Jenis',
            'Merk',
            'Status',
            'Nama CS',
            'Alasan',
            'Sub Alasan',
            'Alasan CAPS',
            'Order ID'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [

            1 => [
                'font' => [
                    'bold' => true,
                ],
            ],
        ];
    }
}