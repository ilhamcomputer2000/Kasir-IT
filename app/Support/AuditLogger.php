<?php

namespace App\Support;

use App\Models\AuditLog;

class AuditLogger
{
    public static function log(string $action, ?string $model = null, ?int $modelId = null, array $payload = []): void
    {
        try {
            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => $action,
                'model' => $model,
                'model_id' => $modelId,
                'route' => request()->path(),
                'method' => request()->method(),
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'payload' => $payload,
            ]);
        } catch (\Throwable $e) {
            // Do not break business flow when audit logging fails.
        }
    }
}
