<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct(
        protected ReportService $reportService
    ) {}

    public function index()
    {
        return view('reports.index');
    }

    public function export(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'format' => 'required|in:pdf,csv'
        ]);

        $userId = $request->user()->id;
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        if ($request->format === 'pdf') {
            $pdf = $this->reportService->generatePdf($userId, $startDate, $endDate);
            return response($pdf)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'attachment; filename="KosBudget_Report_'.$startDate.'_to_'.$endDate.'.pdf"');
        }

        if ($request->format === 'csv') {
            $csv = $this->reportService->generateCsv($userId, $startDate, $endDate);
            return response($csv)
                ->header('Content-Type', 'text/csv')
                ->header('Content-Disposition', 'attachment; filename="KosBudget_Report_'.$startDate.'_to_'.$endDate.'.csv"');
        }
        
        return redirect()->back();
    }
}
