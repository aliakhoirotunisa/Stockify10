<?php

namespace App\Http\Controllers;

use App\Services\AuditLogService;

class AuditLogController extends Controller
{
    protected $auditLogService;

    public function __construct(AuditLogService $auditLogService)
    {
        $this->auditLogService = $auditLogService;
    }

    public function index()
    {
        $logs = $this->auditLogService->getAllLogs();

        return view('audit-logs.index', compact('logs'));
    }
}
