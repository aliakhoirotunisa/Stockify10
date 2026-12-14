<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\ReportService;
use App\Repositories\ReportRepository;

class ReportServiceTest extends TestCase
{
    /**
     * Menguji pengambilan seluruh data laporan.
     */
    public function test_it_returns_all_report_data_from_repository(): void
    {
        $repository = $this->createMock(ReportRepository::class);

        $expectedProducts = collect([
            (object) ['id' => 1, 'name' => 'Kemeja Casual'],
            (object) ['id' => 2, 'name' => 'Kaos Polos'],
        ]);

        $expectedIncomings = collect([
            (object) ['id' => 1, 'quantity' => 10],
        ]);

        $expectedOutgoings = collect([
            (object) ['id' => 1, 'quantity' => 3],
        ]);

        $expectedOpnames = collect([
            (object) ['id' => 1, 'difference' => 2],
        ]);

        $repository->expects($this->once())
            ->method('getTotalProducts')
            ->willReturn(4);

        $repository->expects($this->once())
            ->method('getTotalStock')
            ->willReturn(43);

        $repository->expects($this->once())
            ->method('getTotalIncoming')
            ->willReturn(11);

        $repository->expects($this->once())
            ->method('getTotalOutgoing')
            ->willReturn(3);

        $repository->expects($this->once())
            ->method('getTotalOpname')
            ->willReturn(4);

        $repository->expects($this->once())
            ->method('getProducts')
            ->willReturn($expectedProducts);

        $repository->expects($this->once())
            ->method('getIncomings')
            ->willReturn($expectedIncomings);

        $repository->expects($this->once())
            ->method('getOutgoings')
            ->willReturn($expectedOutgoings);

        $repository->expects($this->once())
            ->method('getOpnames')
            ->willReturn($expectedOpnames);

        $service = new ReportService($repository);

        $result = $service->getReportData();

        // Memeriksa lima ringkasan laporan.
        $this->assertEquals(4, $result['totalProducts']);
        $this->assertEquals(43, $result['totalStock']);
        $this->assertEquals(11, $result['totalIncoming']);
        $this->assertEquals(3, $result['totalOutgoing']);
        $this->assertEquals(4, $result['totalOpname']);

        // Memeriksa empat kumpulan data laporan.
        $this->assertSame($expectedProducts, $result['products']);
        $this->assertSame($expectedIncomings, $result['incomings']);
        $this->assertSame($expectedOutgoings, $result['outgoings']);
        $this->assertSame($expectedOpnames, $result['opnames']);

        $this->assertCount(2, $result['products']);
        $this->assertCount(1, $result['incomings']);
        $this->assertCount(1, $result['outgoings']);
        $this->assertCount(1, $result['opnames']);
    }
}

