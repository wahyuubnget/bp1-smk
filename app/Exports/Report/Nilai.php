<?php

namespace App\Exports\Report;

use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\{
    WithStyles,
    WithHeadings,
    FromCollection,
    WithColumnWidths
};

class Nilai implements FromCollection, WithHeadings, WithColumnWidths, WithStyles
{
    protected $siswa;

    public function __construct($siswa)
    {
        $this->siswa = $siswa;
    }

    public function headings(): array
    {
        return [
            'Kelas',
            'NIS',
            'Nama',
            'Mata Pelajaran',
            'S1',
            'S2',
            'S3',
            'NA Sumatif',
            'PSTS',
            'PSAT',
            'NR',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 12,
            'B' => 15,
            'C' => 30,
            'D' => 30,
            'E' => 8,
            'F' => 8,
            'G' => 8,
            'H' => 12,
            'I' => 10,
            'J' => 10,
            'K' => 10,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [

            // Header
            1 => [
                'font' => [
                    'bold' => true,
                    'size' => 12,
                ],
            ],

            // Header rata tengah
            'A1:K1' => [
                'alignment' => [
                    'horizontal' => 'center',
                ],
            ],

            // Isi tabel
            'A2:K1000' => [
                'alignment' => [
                    'horizontal' => 'left',
                ],
            ],

        ];
    }

    public function collection()
    {
        return $this->siswa;
    }
}