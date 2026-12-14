<?php

namespace App\Repositories;

use App\Models\AuditLog;

class AuditLogRepository
{
    // Mengambil daftar aktivitas
    public function getAll()
    {
        return AuditLog::with('user')
            ->latest()
            ->paginate(15);
    }

    // Menyimpan aktivitas baru
    public function create(array $data)
    {
        return AuditLog::create($data);
    }
}
