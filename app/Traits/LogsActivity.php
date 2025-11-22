<?php

namespace App\Traits;

use App\Models\AuditTrail;
use Google\Service\ServiceControl\Auth;

trait LogsActivity
{
    public function log_activity($action, $model, $description = null, $changes = null)
    {
        AuditTrail::create([
            'user_id'     => auth()->user()->id ?? null,
            'action'      => $action,
            'model_type'  => get_class($model),
            'model_id'    => $model->id,
            'description' => $description,
            'changes'     => $changes,
        ]);
    }
}
