<!DOCTYPE html>
<html>
<head>
    <title>Laporan Progres</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 11pt; color: #1e293b; line-height: 1.5; margin: 0; padding: 0; }
        .header { border-b: 2px solid #0f172a; padding-bottom: 10px; mb: 20px; }
        .title { font-size: 18pt; font-weight: bold; color: #0f172a; }
        .meta { font-size: 9pt; color: #64748b; }
        .rq-block { page-break-inside: avoid; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; margin-bottom: 20px; }
        .rq-title { font-size: 13pt; font-weight: bold; color: #1e3a8a; border-bottom: 1px solid #e2e8f0; padding-bottom: 5px; margin-bottom: 10px; }
        .section-title { font-size: 9pt; font-weight: bold; color: #94a3b8; text-transform: uppercase; tracking: 0.5px; margin-top: 10px; margin-bottom: 3px; }
        .grid { width: 100%; margin-top: 10px; border-collapse: collapse; }
        .grid td { font-size: 9.5pt; padding: 6px; border: 1px solid #f1f5f9; background: #f8fafc; }
        .label { font-weight: bold; color: #475569; width: 25%; }
        .badge { display: inline-block; padding: 2px 6px; font-size: 9pt; font-weight: bold; border-radius: 4px; background-color: #0f172a; color: white; }
        .text-box { font-size: 10pt; background: #ffffff; border-left: 3px solid #cbd5e1; padding-left: 8px; margin-top: 4px; color: #334155; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">THESIS PROGRESS REPORT</div>
        <div class="meta">Diekspor secara otomatis pada: {{ now()->format('d F Y, H:i') }} WIB</div>
    </div>

    @foreach($researchQuestions as $rq)
        @php $latestLog = $rq->progressLogs->first() ?? (object)[]; @endphp
        <div class="rq-block">
            <div class="rq-title">
                {{ $rq->kode_rq }} 
                <span style="float: right;" class="badge">{{ $latestLog->persentase ?? 0 }}% Done</span>
            </div>

            <div class="section-title">Rumusan Pertanyaan (Setelah Revisi)</div>
            <div style="font-weight: 500;">{{ $rq->pertanyaan_revisi }}</div>

            <table class="grid">
                <tr>
                    <td class="label">Metodologi</td><td>{{ $rq->metodologi }}</td>
                    <td class="label">IPO / Tipe</td><td>{{ $rq->ipo }} / {{ $rq->jenis_pertanyaan }}</td>
                </tr>
                <tr>
                    <td class="label">Jenis Data</td><td>{{ $rq->jenis_data }}</td>
                    <td class="label">Teknik Analisis</td><td>{{ $rq->teknik_analisis }}</td>
                </tr>
                <tr>
                    <td class="label">Tahap Riset</td><td><span style="font-weight: bold;">{{ $latestLog->tahap ?? '-' }}</span></td>
                    <td class="label">Status Luaran</td><td>{{ $latestLog->luaran ?? 'Belum Mulai' }}</td>
                </tr>
                <tr>
                    <td class="label">Status Laporan</td><td colspan="3">{{ $latestLog->penulisan_laporan ?? 'Belum Mulai' }}</td>
                </tr>
            </table>

            <div class="section-title">Catatan Kendala Penelitian</div>
            <div class="text-box">
                {{ $latestLog->kendala ?? 'Tidak ada kendala sistematis yang dicatat.' }}
            </div>
        </div>
    @endforeach
</body>
</html>