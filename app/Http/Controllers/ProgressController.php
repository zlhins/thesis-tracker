<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ResearchQuestion;
use App\Models\ProgressLog;
use Inertia\Inertia;
use App\Exports\ThesisExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ProgressController extends Controller
{
    // Mengambil semua data dan merender halaman React
    public function index()
{
    // Hapus ->limit(1), biarkan sistem menarik riwayat dan React yang mengambil urutan [0]
    $researchQuestions = ResearchQuestion::with(['progressLogs' => function($query) {
        $query->latest(); 
    }])->get();

    return Inertia::render('Dashboard', [
        'researchQuestions' => $researchQuestions
    ]);
}

    // Menyimpan log pembaruan baru dari React
public function store(Request $request)
    {
        // Validasi disesuaikan: 'status' dihapus, luaran & penulisan_laporan tetap divalidasi
        $validated = $request->validate([
            'research_question_id' => 'required|exists:research_questions,id',
            'tahap'                => 'nullable|string',
            'persentase'           => 'required|integer', 
            'luaran'               => 'nullable|string',
            'penulisan_laporan'    => 'nullable|string', 
            'kendala'              => 'nullable|string',
        ]);

        ProgressLog::create($validated);

        return redirect()->back();
    }

    public function exportExcel()
{
    return Excel::download(new ThesisExport, 'Laporan_Progres.xlsx');
}

public function exportPdf()
{
    $researchQuestions = ResearchQuestion::with(['progressLogs' => function($query) {
        $query->latest();
    }])->get();

    $pdf = Pdf::loadView('exports.thesis_pdf', compact('researchQuestions'));
    
    // Set ukuran kertas ke A4 Portrait
    return $pdf->setPaper('a4', 'portrait')->download('Laporan_Progres.pdf');
}
}