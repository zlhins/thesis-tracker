<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
</head>
<body>
    <table>
        <thead>
            <tr>
                <th colspan="11" style="font-weight: bold; background-color: #0F172A; color: #FFFFFF; text-align: center; height: 30px;">
                    LAPORAN PROGRES
                </th>
            </tr>
            <tr>
                <th style="font-weight: bold; background-color: #e2e8f0; text-align: center;">Kode</th>
                <th style="font-weight: bold; background-color: #e2e8f0; text-align: center;">Research Question (Revisi Final)</th>
                <th style="font-weight: bold; background-color: #e2e8f0; text-align: center;">Tipe & IPO</th>
                <th style="font-weight: bold; background-color: #e2e8f0; text-align: center;">Metodologi</th>
                <th style="font-weight: bold; background-color: #e2e8f0; text-align: center;">Jenis Data</th>
                <th style="font-weight: bold; background-color: #e2e8f0; text-align: center;">Pengumpulan Data</th>
                <th style="font-weight: bold; background-color: #e2e8f0; text-align: center;">Teknik Analisis</th>
                <th style="font-weight: bold; background-color: #1E3A8A; color: #ffffff; text-align: center;">Tahap & Progres</th>
                <th style="font-weight: bold; background-color: #1E3A8A; color: #ffffff; text-align: center;">Status Luaran & Laporan</th>
                <th style="font-weight: bold; background-color: #1E3A8A; color: #ffffff; text-align: center;">Catatan Kendala</th>
                <th style="font-weight: bold; background-color: #1E3A8A; color: #ffffff; text-align: center;">Update Terakhir</th>
            </tr>
        </thead>
        <tbody>
            @foreach($researchQuestions as $rq)
                @php $latestLog = $rq->progressLogs->first() ?? (object)[]; @endphp
                <tr>
                    <td style="text-align: center; font-weight: bold;">{{ $rq->kode_rq }}</td>
                    <td>{{ $rq->pertanyaan_revisi }}</td>
                    
                    <td style="text-align: center;">{{ $rq->jenis_pertanyaan }}<br />({{ $rq->ipo }})</td>
                    <td>{{ $rq->metodologi }}</td>
                    <td>{{ $rq->jenis_data }}</td>
                    <td>{{ $rq->teknik_pengumpulan }}</td>
                    <td>{{ $rq->teknik_analisis }}</td>
                    <td style="text-align: center; font-weight: bold;">
                        {{ $latestLog->tahap ?? '-' }}<br />
                        ({{ isset($latestLog->persentase) ? $latestLog->persentase.'%' : '0%' }})
                    </td>
                    <td>
                        Luaran: {{ $latestLog->luaran ?? 'Belum Mulai' }}<br />
                        Laporan: {{ $latestLog->penulisan_laporan ?? 'Belum Mulai' }}
                    </td>
                    <td>{{ $latestLog->kendala ?? '-' }}</td>
                    <td style="text-align: center;">{{ isset($latestLog->created_at) ? $latestLog->created_at->format('d-m-Y') : '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>