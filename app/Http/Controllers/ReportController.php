<?php

namespace App\Http\Controllers;

use App\Models\Farmer;
use App\Models\Crop;
use App\Models\Field;
use App\Exports\ReportExport;
use Mpdf\Mpdf;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    // Ø¯ Ø±Ø§Ù¾ÙˆØ±ÙˆÙ†Ùˆ Ù¾Ø§Ú¼Ù‡
    public function index()
    {
        $totalFarmers = Farmer::count();
        $totalCrops = Crop::count();
        $totalFields = Field::count();

        $farmers = Farmer::latest()->get();
        $crops = Crop::latest()->get();
        $fields = Field::with('farmer')->latest()->get();

        return view('reports.index', compact(
            'totalFarmers',
            'totalCrops',
            'totalFields',
            'farmers',
            'crops',
            'fields'
        ));
    }

    // PDF Ø±Ø§Ù¾ÙˆØ±
    public function exportPdf()
    {
        $totalFarmers = Farmer::count();
        $totalCrops = Crop::count();
        $totalFields = Field::count();

        $farmers = Farmer::latest()->get();
        $crops = Crop::latest()->get();
        $fields = Field::with('farmer')->latest()->get();

        $html = view('reports.pdf', compact(
            'totalFarmers',
            'totalCrops',
            'totalFields',
            'farmers',
            'crops',
            'fields'
        ))->render();

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'orientation' => 'P',
            'tempDir' => storage_path('app/mpdf'),
            'default_font' => 'dejavusans',
            'autoScriptToLang' => true,
            'autoLangToFont' => true,
        ]);

        $mpdf->SetDirectionality('rtl');
        $mpdf->WriteHTML($html);

        return response(
            $mpdf->Output('agriculture-report.pdf', 'S'),
            200,
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="agriculture-report.pdf"',
            ]
        );
    }

    // Excel Ø±Ø§Ù¾ÙˆØ±
    public function exportExcel()
    {
        return Excel::download(
            new ReportExport,
            'agriculture-report.xlsx'
        );
    }
}
