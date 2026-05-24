<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResearchQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_rq', 
        'pertanyaan_proposal', 'fenomena', 'produk', 'proses', 
        'pertanyaan_revisi', 'ipo', 'jenis_pertanyaan', 
        'metodologi', 'jenis_data', 'teknik_pengumpulan', 'teknik_analisis'
    ];

    // Relasi: 1 RQ punya banyak log progres. Kita urutkan dari yang terbaru.
    public function progressLogs()
    {
        return $this->hasMany(ProgressLog::class)->orderBy('created_at', 'desc');
    }
}