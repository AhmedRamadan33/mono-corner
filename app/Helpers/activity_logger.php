<?php

use App\Models\AuditTrail;

function log_activity($action, $model, $description = null, $changes = null)
{
    AuditTrail::create([
        'user_id' => auth()->id(),
        'action' => $action,
        'model_type' => get_class($model),
        'model_id' => $model->id,
        'description' => $description,
        'changes' => $changes,
    ]);
}
