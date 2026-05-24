import React, { useState, useEffect } from 'react';
import { useForm } from '@inertiajs/react';

export default function Dashboard({ researchQuestions = [] }) {
    const [activeRq, setActiveRq] = useState(researchQuestions[0] || null);

    // Form diatur dengan nilai default untuk dropdown baru
    const { data, setData, post, processing, recentlySuccessful } = useForm({
        research_question_id: '',
        tahap: '',
        persentase: '0', 
        luaran: 'Belum Mulai',
        penulisan_laporan: 'Belum Mulai',
        kendala: '',
    });

    useEffect(() => {
        if (activeRq) {
            const latestLog = activeRq.progress_logs?.[0] || {};
            setData({
                research_question_id: activeRq.id,
                tahap: latestLog.tahap || '',
                persentase: latestLog.persentase?.toString() || '0',
                luaran: latestLog.luaran || 'Belum Mulai', 
                penulisan_laporan: latestLog.penulisan_laporan || 'Belum Mulai',
                kendala: '', // Tetap dikosongkan agar siap ditik catatan hambatan baru
            });
        }
    }, [activeRq]);

    const submitProgress = (e) => {
        e.preventDefault();
        post('/progress', { preserveScroll: true });
    };

    return (
        <div className="flex h-screen bg-slate-50 font-sans text-slate-800">
            {/* PANEL KIRI */}
            <div className="w-1/3 bg-white border-r border-slate-200 flex flex-col">
                <div className="p-6 border-b border-slate-200 flex justify-between items-center">
    <h1 className="text-xl font-bold tracking-tight text-slate-900">Thesis Tracker</h1>
    <div className="flex space-x-2">
        <a 
            href="/export/excel" 
            className="text-[11px] font-bold bg-emerald-700 text-white px-2.5 py-1.5 rounded shadow-sm hover:bg-emerald-800 transition"
        >
            Excel
        </a>
        <a 
            href="/export/pdf" 
            className="text-[11px] font-bold bg-rose-700 text-white px-2.5 py-1.5 rounded shadow-sm hover:bg-rose-800 transition"
        >
            PDF
        </a>
    </div>
</div>
                <div className="overflow-y-auto flex-1 p-4 space-y-2">
                    {researchQuestions?.map((rq) => {
                        const isActive = activeRq?.id === rq.id;
                        const latestLog = rq.progress_logs?.[0] || {};
                        const latestPercent = latestLog.persentase || 0;
                        const latestLuaran = latestLog.luaran || 'Belum Mulai';
                        
                        return (
                            <div 
                                key={rq.id}
                                onClick={() => setActiveRq(rq)}
                                className={`p-4 rounded-lg cursor-pointer border transition-all duration-200 ${
                                    isActive 
                                    ? 'bg-slate-900 text-white border-slate-900 shadow-md' 
                                    : 'bg-white border-slate-200 hover:border-slate-400 text-slate-700'
                                }`}
                            >
                                <div className="font-bold flex justify-between items-center">
                                    <span>{rq.kode_rq}</span>
                                    <span className={`text-xs px-2 py-1 rounded font-bold ${
                                        isActive ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700'
                                    }`}>
                                        {latestPercent}%
                                    </span>
                                </div>
                                <div className={`text-xs mt-2 ${isActive ? 'text-slate-300' : 'text-slate-500'}`}>
                                    Luaran: {latestLuaran}
                                </div>
                            </div>
                        );
                    })}
                </div>
            </div>

            {/* PANEL KANAN */}
            <div className="w-2/3 flex flex-col overflow-y-auto">
                {activeRq ? (
                    <div className="p-8 max-w-4xl w-full">
                        
                        {/* Header Info Statis */}
                        <div className="mb-8 p-6 bg-white rounded-xl shadow-sm border border-slate-100">
                            <div className="flex justify-between items-start mb-4">
                                <h2 className="text-2xl font-bold text-slate-900">{activeRq.kode_rq}</h2>
                                <span className="bg-slate-100 text-slate-600 px-3 py-1 rounded-full text-xs font-semibold border border-slate-200">
                                    {activeRq.jenis_pertanyaan || 'Tipe RQ'}
                                </span>
                            </div>
                            
                            <div className="mb-6">
                                <h3 className="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Setelah Revisi Proposal</h3>
                                <p className="text-sm leading-relaxed mb-4 text-slate-800 font-medium">
                                    {activeRq.pertanyaan_revisi}
                                </p>
                                <div className="grid grid-cols-2 gap-4 text-xs bg-slate-50 p-4 rounded-lg border border-slate-100">
                                    <div><span className="font-semibold text-slate-700">Metodologi:</span> {activeRq.metodologi}</div>
                                    <div><span className="font-semibold text-slate-700">Jenis Data:</span> {activeRq.jenis_data}</div>
                                    <div><span className="font-semibold text-slate-700">IPO:</span> {activeRq.ipo}</div>
                                    <div className="col-span-2"><span className="font-semibold text-slate-700">Teknik Analisis:</span> {activeRq.teknik_analisis}</div>
                                </div>
                            </div>

                            <details className="group">
                                <summary className="text-xs font-semibold text-slate-500 cursor-pointer hover:text-slate-900 list-none">
                                    + Tampilkan Data Saat Proposal (Pre-Revisi)
                                </summary>
                                <div className="mt-3 text-xs text-slate-600 space-y-3 bg-slate-50 p-4 rounded-lg border border-slate-100">
                                    <p><span className="font-semibold block mb-1">Pertanyaan Awal:</span> {activeRq.pertanyaan_proposal}</p>
                                    <p><span className="font-semibold block mb-1">Fenomena:</span> {activeRq.fenomena}</p>
                                    <p><span className="font-semibold block mb-1">Produk:</span> {activeRq.produk}</p>
                                </div>
                            </details>
                        </div>

                        {/* Form Update Progres */}
                        <form onSubmit={submitProgress} className="bg-white p-6 rounded-xl shadow-sm border border-slate-100">
                            <h3 className="text-lg font-bold mb-6 border-b border-slate-100 pb-2">Log Pengerjaan Baru</h3>
                            
                            {/* Baris 1: Tahap & Persentase */}
                            <div className="grid grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label className="block text-xs font-semibold text-slate-700 mb-2">Tahap Riset</label>
                                    <select value={data.tahap} onChange={e => setData('tahap', e.target.value)} className="w-full border-slate-300 rounded-md shadow-sm focus:border-slate-900 focus:ring-slate-900 text-sm font-medium text-slate-700">
                                        <option value="">Pilih Tahap...</option>
                                        <option value="Tahap I">Tahap I</option>
                                        <option value="Tahap II">Tahap II</option>
                                        <option value="Tahap III">Tahap III</option>
                                    </select>
                                </div>

                                <div>
                                    <label className="block text-xs font-semibold text-slate-700 mb-2">Persentase Progres</label>
                                    <select value={data.persentase} onChange={e => setData('persentase', e.target.value)} className="w-full border-slate-300 rounded-md shadow-sm focus:border-slate-900 focus:ring-slate-900 text-sm font-bold text-slate-900">
                                        <option value="0">0%</option>
                                        <option value="25">25%</option>
                                        <option value="50">50%</option>
                                        <option value="75">75%</option>
                                        <option value="100">100%</option>
                                    </select>
                                </div>
                            </div>

                            {/* Baris 2: Dropdown Luaran & Penulisan */}
                            <div className="grid grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label className="block text-xs font-semibold text-slate-700 mb-2">Status Luaran</label>
                                    <select value={data.luaran} onChange={e => setData('luaran', e.target.value)} className="w-full border-slate-300 rounded-md shadow-sm focus:border-slate-900 focus:ring-slate-900 text-sm">
                                        <option value="Belum Mulai">Belum Mulai</option>
                                        <option value="On Progress">On Progress</option>
                                        <option value="Finalisasi RQ">Finalisasi RQ</option>
                                        <option value="Selesai">Selesai</option>
                                    </select>
                                </div>

                                <div>
                                    <label className="block text-xs font-semibold text-slate-700 mb-2">Status Penulisan Laporan</label>
                                    <select value={data.penulisan_laporan} onChange={e => setData('penulisan_laporan', e.target.value)} className="w-full border-slate-300 rounded-md shadow-sm focus:border-slate-900 focus:ring-slate-900 text-sm">
                                        <option value="Belum Mulai">Belum Mulai</option>
                                        <option value="On Progress">On Progress</option>
                                        <option value="Finalisasi RQ">Finalisasi RQ</option>
                                        <option value="Selesai">Selesai</option>
                                    </select>
                                </div>
                            </div>

                            {/* Baris 3: Area Ketik (Hanya Kendala) */}
                            <div className="mb-6">
                                <label className="block text-xs font-semibold text-slate-700 mb-2">Catatan Kendala (Jika ada)</label>
                                <textarea value={data.kendala} onChange={e => setData('kendala', e.target.value)} rows="3" className="w-full text-sm rounded-md border-slate-300 focus:ring-slate-900 focus:border-slate-900 shadow-sm placeholder-slate-400" placeholder="Ketik hambatan spesifik di sini..."></textarea>
                            </div>

                            <div className="flex items-center space-x-4">
                                <button type="submit" disabled={processing} className="bg-slate-900 text-white px-6 py-2.5 rounded-md font-semibold text-sm shadow-md hover:bg-slate-800 disabled:opacity-50 transition">
                                    {processing ? 'Menyimpan...' : 'Simpan Pembaruan'}
                                </button>
                                {recentlySuccessful && <span className="text-sm text-green-600 font-medium">Data berhasil diperbarui!</span>}
                            </div>
                        </form>

                    </div>
                ) : (
                    <div className="flex-1 flex items-center justify-center text-slate-400 text-sm">
                        Memuat data...
                    </div>
                )}
            </div>
        </div>
    );
}