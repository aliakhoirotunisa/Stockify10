<?php

namespace Tests\Unit;

use Tests\TestCase;
use Mockery;
use Illuminate\Support\Collection;
use App\Services\AuditLogService;
use App\Repositories\AuditLogRepository;

class AuditLogServiceTest extends TestCase
{
    protected $auditLogRepository;
    protected $auditLogService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->auditLogRepository = Mockery::mock(AuditLogRepository::class);

        $this->auditLogService = new AuditLogService(
            $this->auditLogRepository
        );
    }

    protected function tearDown(): void
    {
        Mockery::close();

        parent::tearDown();
    }

    /** @test */
    public function it_returns_all_logs_from_repository()
    {
        $logs = collect([
            (object) ['activity' => 'Login'],
            (object) ['activity' => 'Logout'],
        ]);

        $this->auditLogRepository
            ->shouldReceive('getAll')
            ->once()
            ->andReturn($logs);

        $result = $this->auditLogService->getAllLogs();

        $this->assertSame($logs, $result);
    }

    /** @test */
    public function it_creates_log_through_repository()
    {
        $data = [
            'user_id' => 1,
            'activity' => 'Login',
            'description' => 'User berhasil login',
        ];

        $log = (object) $data;

        $this->auditLogRepository
            ->shouldReceive('create')
            ->once()
            ->with($data)
            ->andReturn($log);

        $result = $this->auditLogService->createLog($data);

        $this->assertSame($log, $result);
    }
}
