<?php

namespace App\Exports;

use App\Commodity;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CommoditiesExport implements 
    FromCollection, 
    ShouldAutoSize, 
    WithHeadings, 
    WithMapping, 
    WithStyles,
    WithTitle
{
    public function collection()
    {
        return Commodity::all();
    }

    public function headings(): array
    {
        return [
            'No',
            'Kode Aset',
            'Jenis Aset',
            'Nama Aset',
            'Merek',
            'Bahan',
            'Asal Perolehan',
            'Lokasi',
            'Tahun Pembelian',
            'Kondisi',
            'Kuantitas',
            'Harga',
            'Harga Satuan',
            'Keterangan',
        ];
    }

    public function map($row): array
    {
        static $i = 0;
        $i++;

        return [
            $i,
            $row->item_code,
            $row->asset_type,
            $row->name,
            $row->brand,
            $row->material,
            $row->commodity_acquisition->name ?? '-',
            $row->commodity_location->name ?? '-',
            $row->year_of_purchase,
            $row->getConditionName(),
            $row->quantity,
            $row->price,
            $row->price_per_item,
            $row->note,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Apply styles to the header row
        return [
            1 => [ // Row 1 (headings)
                'font' => ['bold' => true, 'size' => 12],
                'alignment' => ['horizontal' => 'center'],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FFCCE5FF'], // Light blue background
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        'color' => ['argb' => 'FF000000'],
                    ],
                ],
            ],
        ];
    }

    public function title(): string
    {
        return 'Data Aset';
    }
}
