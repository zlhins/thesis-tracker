<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgressLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'research_question_id', 'tahap', 'persentase', 'status', 
        'luaran', 'penulisan_laporan', 'kendala'
    ];

    // Relasi: Log ini milik siapa?
    public function researchQuestion()
    {
        return $this->belongsTo(ResearchQuestion::class);
    }
}