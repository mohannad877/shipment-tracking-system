<?php

namespace App\Traits;

use App\Models\AuditLog;

trait Auditable
{
    public static function logAction($userId, $action, $description, $ipAddress = null, $userAgent = null, $oldValue = null, $newValue = null)
    {
        AuditLog::create([
            'user_id' => $userId,
            'action' => $action,
            'description' => $description,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
            'old_value' => $oldValue,
            'new_value' => $newValue,
        ]);
    }
}
