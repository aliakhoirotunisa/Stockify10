<?php

namespace App\Services;

use App\Repositories\DashboardRepository;

class DashboardService
{
    protected $dashboardRepository;

    public function __construct(DashboardRepository $dashboardRepository)
    {
        $this->dashboardRepository = $dashboardRepository;
    }

    public function getDashboardData()
    {
        $totalProducts = $this->dashboardRepository->getTotalProducts();
        $totalStock = $this->dashboardRepository->getTotalStock();
        $lowStock = $this->dashboardRepository->getLowStockCount();
        $totalSuppliers = $this->dashboardRepository->getTotalSuppliers();

        $months = [
            'Jan', 'Feb', 'Mar', 'Apr',
            'Mei', 'Jun', 'Jul', 'Agu',
            'Sep', 'Okt', 'Nov', 'Des'
        ];

        $incomingData = array_fill(0, 12, 0);
        $outgoingData = array_fill(0, 12, 0);

        $year = date('Y');

        $incomingTransactions =
            $this->dashboardRepository->getMonthlyIncoming($year);

        foreach ($incomingTransactions as $transaction) {
            $incomingData[$transaction->month - 1] =
                (int) $transaction->total;
        }

        $outgoingTransactions =
            $this->dashboardRepository->getMonthlyOutgoing($year);

        foreach ($outgoingTransactions as $transaction) {
            $outgoingData[$transaction->month - 1] =
                (int) $transaction->total;
        }

        return compact(
            'totalProducts',
            'totalStock',
            'lowStock',
            'totalSuppliers',
            'months',
            'incomingData',
            'outgoingData'
        );
    }
}
