<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use App\Exports\ReportExport;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    protected $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    public function index()
    {
        $data = $this->reportService->getReportData();

        return view('reports.index', $data);
    }

    public function export()
    {
        $data = $this->reportService->getReportData();

        return Excel::download(
            new ReportExport($data),
            'laporan-stockify.xlsx'
        );
    }
}
