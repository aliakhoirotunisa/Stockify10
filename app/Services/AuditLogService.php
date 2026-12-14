<?php

namespace App\Services;

use App\Repositories\AuditLogRepository;

class AuditLogService
{
    protected $auditLogRepository;

    public function __construct(AuditLogRepository $auditLogRepository)
    {
        $this->auditLogRepository = $auditLogRepository;
    }

    // Mengambil daftar aktivitas
    public function getAllLogs()
    {
        return $this->auditLogRepository->getAll();
    }

    // Mencatat aktivitas baru
    public function createLog(array $data)
    {
        return $this->auditLogRepository->create($data);
    }
}
