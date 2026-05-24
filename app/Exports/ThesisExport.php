<?php

namespace App\Exports;

use App\Models\ResearchQuestion;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ThesisExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    public function collection()
    {
        return ResearchQuestion::with(['progressLogs' => function($query) {
            $query->latest();
        }])->get();
    }

    // Memetakan 18 kolom secara utuh sesuai file contoh
    public function map($rq): array
    {
        $latestLog = $rq->progressLogs->first() ?? (object)[];
        
        return [
            $rq->kode_rq,
            $rq->pertanyaan_proposal,
            $rq->fenomena,
            $rq->produk,
            $rq->proses,
            $rq->pertanyaan_revisi,
            $rq->ipo,
            $rq->jenis_pertanyaan,
            $rq->metodologi,
            $rq->jenis_data,
            $rq->teknik_pengumpulan,
            $rq->teknik_analisis,
            $latestLog->tahap ?? '-',
            isset($latestLog->persentase) ? $latestLog->persentase . '%' : '0%',
            $latestLog->luaran ?? 'Belum Mulai',
            $latestLog->penulisan_laporan ?? 'Belum Mulai',
            $latestLog->kendala ?? '',
            isset($latestLog->created_at) ? $latestLog->created_at->format('d-m-Y H:i') : '-'
        ];
    }

    public function headings(): array
    {
        return [
            // Baris 1: Header Grup (Akan di-merge di fungsi styles)
            [
                'Research Question', '', '', '', '', 
                'Metode Setelah Revisi Proposal', '', '', '', '', '', '', 
                'Progress Log Tracker', '', '', '', '', ''
            ],
            // Baris 2: Nama Kolom Detail (A sampai R)
            [
                'Kode RQ', 'Saat Proposal', 'Fenomena', 'Produk', 'Proses',
                'Setelah Revisi Proposal', 'IPO', 'Jenis Pertanyaan', 'Strategi Penelitian Utama',
                'Jenis Data', 'Teknik Pengumpulan Data', 'Teknik Analisis',
                'Tahap', 'Persentase', 'Status Luaran', 'Status Penulisan Laporan',
                'Kendala', 'Tanggal Update'
            ]
        ];
    }

    // Membatasi lebar seluruh 18 kolom agar memicu teks turun ke bawah
    public function columnWidths(): array
    {
        return [
            'A' => 8, 'B' => 12, 'C' => 12, 'D' => 12, 'E' => 12, 
            'F' => 12, 'G' => 6, 'H' => 10, 'I' => 10, 'J' => 10, 
            'K' => 12, 'L' => 12, 'M' => 10, 'N' => 10, 'O' => 10, 
            'P' => 10, 'Q' => 12, 'R' => 10,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Merge Grup Header Baris 1
        $sheet->mergeCells('A1:E1'); // Research Question
        $sheet->mergeCells('F1:L1'); // Metode Setelah Revisi
        $sheet->mergeCells('M1:R1'); // Progress Tracker

        // Style Baris 1 (Grup Header)
        $sheet->getStyle('A1:E1')->applyFromArray(['fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => '0F172A']], 'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']]]);
        $sheet->getStyle('F1:L1')->applyFromArray(['fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => '1E3A8A']], 'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']]]);
        $sheet->getStyle('M1:R1')->applyFromArray(['fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => '475569']], 'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']]]);
        
        $sheet->getStyle('A1:R1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Style Baris 2 (Sub-Header)
        $sheet->getStyle('A2:R2')->applyFromArray([
            'font' => ['bold' => true],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => 'E2E8F0']]
        ]);

        // Aktifkan Wrap Text & Rata Atas untuk SELURUH Data (Kolom A sampai R)
        $sheet->getStyle('A:R')->applyFromArray([
            'alignment' => [
                'vertical' => Alignment::VERTICAL_TOP, 
                'wrapText' => true 
            ]
        ]);
        
        // Ratakan tengah untuk kolom-kolom pendek
        $sheet->getStyle('A:A')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('G:G')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('H:H')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('M:N')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle('R:R')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    }
}