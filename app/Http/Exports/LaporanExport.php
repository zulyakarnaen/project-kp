<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class LaporanExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $data;
    protected $type;

    public function __construct($data, $type)
    {
        $this->data = $data;
        $this->type = $type;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        switch ($this->type) {
            case 'jadwal':
                return [
                    'No',
                    'Hari',
                    'Waktu',
                    'Mata Kuliah',
                    'Dosen',
                    'Ruangan',
                    'Status',
                    'Dibuat Pada'
                ];

            case 'kegiatan':
                return [
                    'No',
                    'Nama Kegiatan',
                    'Tanggal',
                    'Waktu',
                    'Lokasi',
                    'Jumlah Peserta',
                    'Status',
                    'Deskripsi',
                    'Dibuat Pada'
                ];

            case 'menu-harian':
                return [
                    'No',
                    'Tanggal',
                    'Sarapan',
                    'Makan Siang',
                    'Makan Malam',
                    'Total Kalori',
                    'Harga',
                    'Dibuat Pada'
                ];

            default:
                return ['No', 'Data'];
        }
    }

    public function map($row): array
    {
        static $no = 0;
        $no++;

        switch ($this->type) {
            case 'jadwal':
                return [
                    $no,
                    $row->hari ?? '-',
                    $row->waktu ?? '-',
                    $row->mata_kuliah ?? '-',
                    $row->dosen ?? '-',
                    $row->ruangan ?? '-',
                    $row->status ?? '-',
                    $row->created_at ? Carbon::parse($row->created_at)->format('d/m/Y H:i') : '-'
                ];

            case 'kegiatan':
                return [
                    $no,
                    $row->nama ?? '-',
                    $row->tanggal ? Carbon::parse($row->tanggal)->format('d/m/Y') : '-',
                    $row->waktu ?? '-',
                    $row->lokasi ?? '-',
                    $row->peserta ?? 0,
                    $row->status ?? '-',
                    $row->deskripsi ?? '-',
                    $row->created_at ? Carbon::parse($row->created_at)->format('d/m/Y H:i') : '-'
                ];

            case 'menu-harian':
                return [
                    $no,
                    $row->tanggal ? Carbon::parse($row->tanggal)->format('d/m/Y') : '-',
                    $row->sarapan ?? '-',
                    $row->makan_siang ?? '-',
                    $row->makan_malam ?? '-',
                    $row->kalori ?? 0,
                    $row->harga ? 'Rp ' . number_format($row->harga, 0, ',', '.') : 'Rp 0',
                    $row->created_at ? Carbon::parse($row->created_at)->format('d/m/Y H:i') : '-'
                ];

            default:
                return [$no, 'Unknown data type'];
        }
    }

    public function styles(Worksheet $sheet)
    {
        // Auto-size columns
        foreach (range('A', $sheet->getHighestColumn()) as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        // Style header row
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'size' => 12
                ],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => [
                        'argb' => 'FF4F81BD',
                    ],
                ],
                'font' => [
                    'color' => [
                        'argb' => 'FFFFFFFF',
                    ],
                    'bold' => true,
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    ],
                ],
            ],
        ];
    }

    public function title(): string
    {
        $titles = [
            'jadwal' => 'Laporan Jadwal',
            'kegiatan' => 'Laporan Kegiatan',
            'menu-harian' => 'Laporan Menu Harian'
        ];

        return $titles[$this->type] ?? 'Laporan';
    }
}