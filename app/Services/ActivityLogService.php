<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ActivityLogService
{
    public function log(
        string $action,
        string $module,
        string $description,
        $model = null,
        ?array $properties = null
    ): ActivityLog {
        return ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'module' => $module,
            'model_type' => $model ? get_class($model) : null,
            'model_id' => $model?->id,
            'description' => $description,
            'properties' => $properties,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    public function logCreated(string $module, $model, string $description): ActivityLog
    {
        return $this->log('created', $module, $description, $model, [
            'attributes' => $model->getAttributes(),
        ]);
    }

    public function logUpdated(string $module, $model, array $oldData, string $description): ActivityLog
    {
        return $this->log('updated', $module, $description, $model, [
            'old' => $oldData,
            'new' => $model->getAttributes(),
        ]);
    }

    public function logDeleted(string $module, $model, string $description): ActivityLog
    {
        return $this->log('deleted', $module, $description, $model, [
            'attributes' => $model->getAttributes(),
        ]);
    }

    public function logApproved(string $module, $model, string $approver, string $description): ActivityLog
    {
        return $this->log('approved', $module, $description, $model, [
            'approver' => $approver,
            'approved_at' => now()->toDateTimeString(),
        ]);
    }

    public function logRejected(string $module, $model, string $reason, string $description): ActivityLog
    {
        return $this->log('rejected', $module, $description, $model, [
            'reason' => $reason,
            'rejected_at' => now()->toDateTimeString(),
        ]);
    }

    public function logRevised(string $module, $model, string $note, string $description): ActivityLog
    {
        return $this->log('revised', $module, $description, $model, [
            'revision_note' => $note,
            'revised_at' => now()->toDateTimeString(),
        ]);
    }

    public function getRecentActivities(int $limit = 20)
    {
        return ActivityLog::with('user')
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function getUserActivities($userId, int $limit = 50)
    {
        return ActivityLog::where('user_id', $userId)
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function getModuleActivities(string $module, int $limit = 50)
    {
        return ActivityLog::where('module', $module)
            ->with('user')
            ->latest()
            ->limit($limit)
            ->get();
    }
}
