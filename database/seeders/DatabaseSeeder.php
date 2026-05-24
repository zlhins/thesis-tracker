<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ResearchQuestion;
use App\Models\ProgressLog;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $filePath = storage_path('app/data_thesis.csv');

        if (!file_exists($filePath)) return;

        $fileLines = file($filePath);
        if (empty($fileLines)) return;

        $delimiter = strpos($fileLines[0], ';') !== false ? ';' : ',';
        $handle = fopen($filePath, 'r');

        fgetcsv($handle, 0, $delimiter);
        fgetcsv($handle, 0, $delimiter);

        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
            $kodeRq = $row[0] ?? null; 

            if (!$kodeRq || !str_starts_with(trim($kodeRq), 'RQ')) continue; 

            // Simpan Data Master RQ menggunakan nama kolom yang baru
            $rq = ResearchQuestion::create([
                'kode_rq'             => trim($kodeRq),
                'pertanyaan_proposal' => trim($row[1] ?? ''),
                'fenomena'            => trim($row[2] ?? ''),
                'produk'              => trim($row[3] ?? ''),
                'proses'              => trim($row[4] ?? ''),
                
                // Membaca kolom Setelah Revisi (berada di bagian tengah-kanan CSV)
                'pertanyaan_revisi'   => trim($row[13] ?? $row[5] ?? ''),
                'ipo'                 => trim($row[14] ?? $row[6] ?? ''),
                'jenis_pertanyaan'    => trim($row[15] ?? $row[7] ?? ''),
                'metodologi'          => trim($row[16] ?? $row[8] ?? ''),
                'jenis_data'          => trim($row[17] ?? $row[9] ?? ''),
                'teknik_pengumpulan'  => trim($row[18] ?? $row[10] ?? ''),
                'teknik_analisis'     => trim($row[19] ?? $row[11] ?? ''),
            ]);

            // Simpan Log Progres Awal
            ProgressLog::create([
                'research_question_id' => $rq->id,
                'tahap'                => trim($row[20] ?? ''),
                'persentase'           => (int) trim($row[21] ?? '0'),
                'status'               => trim($row[22] ?? 'Belum Mulai'),
                'luaran'               => trim($row[23] ?? ''),
                'penulisan_laporan'    => trim($row[24] ?? ''),
                'kendala'              => trim($row[25] ?? ''),
            ]);
        }

        fclose($handle);
        $this->command->info("Data berhasil di-seed!");
    }
}