<?php

namespace App\Exports\Report;

use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithStyles;

class Absensi implements FromCollection, WithHeadings, WithColumnWidths, WithStyles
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
            'P 1',
            'P 2',
            'P 3',
            'P 4',
            'P 5',
            'P 6',
            'P 7',
            'P 8',
            'P 9',
            'P 10',
            'P 11',
            'P 12',
            'P 13',
            'P 14',
            'P 15',
            'P 16',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 12,
            'B' => 15,
            'C' => 30,
            'D' => 25,
            'E' => 5,
            'F' => 5,
            'G' => 5,
            'H' => 5,
            'I' => 5,
            'J' => 5,
            'K' => 5,
            'L' => 5,
            'M' => 5,
            'N' => 5,
            'O' => 5,
            'P' => 5,
            'Q' => 5,
            'R' => 5,
            'S' => 5,
            'T' => 5,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [

            // Header bold
            1 => [
                'font' => [
                    'bold' => true,
                ],
            ],

            // Header rata tengah
            'A1:T1' => [
                'alignment' => [
                    'horizontal' => 'center',
                    'vertical' => 'center',
                ],
            ],

            // Isi tabel
            'A2:T200' => [
                'alignment' => [
                    'vertical' => 'center',
                ],
            ],

        ];
    }

    public function collection()
    {
        return $this->siswa;
    }
}