<?php

namespace App\Services;

use App\Repositories\ReportRepository;

class ReportService
{
    protected $reportRepository;

    public function __construct(ReportRepository $reportRepository)
    {
        $this->reportRepository = $reportRepository;
    }

    public function getReportData()
    {
        $totalProducts = $this->reportRepository->getTotalProducts();
        $totalStock = $this->reportRepository->getTotalStock();
        $totalIncoming = $this->reportRepository->getTotalIncoming();
        $totalOutgoing = $this->reportRepository->getTotalOutgoing();
        $totalOpname = $this->reportRepository->getTotalOpname();

        $products = $this->reportRepository->getProducts();
        $incomings = $this->reportRepository->getIncomings();
        $outgoings = $this->reportRepository->getOutgoings();
        $opnames = $this->reportRepository->getOpnames();

        return compact(
            'totalProducts',
            'totalStock',
            'totalIncoming',
            'totalOutgoing',
            'totalOpname',
            'products',
            'incomings',
            'outgoings',
            'opnames'
        );
    }
}
