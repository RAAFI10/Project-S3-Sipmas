<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;


class LaporanExportController extends Controller
{
    public function exportPdf()
    {
        $data = Pengaduan::with(['user','kategori','tanggapan'])->orderBy('id_pengaduan','asc')->get();
        // Use Barryvdh DomPDF if available, otherwise return helpful error
        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.export.pdf', compact('data'));
            return $pdf->download('laporan_pengaduan.pdf');
        }

        return redirect()->back()->with('error', 'PDF export package not installed. Run: "composer require barryvdh/laravel-dompdf" and then "composer update".');
    }
}
