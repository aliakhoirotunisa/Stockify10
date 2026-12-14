<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\DashboardService;
use App\Repositories\DashboardRepository;

class DashboardServiceTest extends TestCase
{
    /**
     * Menguji pengolahan data dashboard dan grafik bulanan.
     */
    public function test_it_returns_dashboard_data_with_monthly_transactions(): void
    {
        $repository = $this->createMock(DashboardRepository::class);

        $repository->expects($this->once())
            ->method('getTotalProducts')
            ->willReturn(4);

        $repository->expects($this->once())
            ->method('getTotalStock')
            ->willReturn(43);

        $repository->expects($this->once())
            ->method('getLowStockCount')
            ->willReturn(1);

        $repository->expects($this->once())
            ->method('getTotalSuppliers')
            ->willReturn(3);

        $repository->expects($this->once())
            ->method('getMonthlyIncoming')
            ->with(date('Y'))
            ->willReturn(collect([
                (object) ['month' => 1, 'total' => 10],
                (object) ['month' => 3, 'total' => 5],
            ]));

        $repository->expects($this->once())
            ->method('getMonthlyOutgoing')
            ->with(date('Y'))
            ->willReturn(collect([
                (object) ['month' => 2, 'total' => 4],
                (object) ['month' => 3, 'total' => 2],
            ]));

        $service = new DashboardService($repository);

        $result = $service->getDashboardData();

        $this->assertEquals(4, $result['totalProducts']);
        $this->assertEquals(43, $result['totalStock']);
        $this->assertEquals(1, $result['lowStock']);
        $this->assertEquals(3, $result['totalSuppliers']);

        $this->assertCount(12, $result['months']);
        $this->assertCount(12, $result['incomingData']);
        $this->assertCount(12, $result['outgoingData']);

        $this->assertEquals(10, $result['incomingData'][0]);
        $this->assertEquals(5, $result['incomingData'][2]);

        $this->assertEquals(4, $result['outgoingData'][1]);
        $this->assertEquals(2, $result['outgoingData'][2]);

        $this->assertEquals(0, $result['incomingData'][1]);
        $this->assertEquals(0, $result['outgoingData'][0]);

        $this->assertEquals('Jan', $result['months'][0]);
        $this->assertEquals('Des', $result['months'][11]);
    }
}
