<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class ApprovalHistory extends Model
{
    protected $fillable = [
        'transaction_uuid',
        'module_name',
        'approval_flow_id',
        'level_order',
        'approved_by',
        'role_id',
        'status',
        'note',
        'approved_at',
        'rejected_at',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'level_order' => 'integer',
    ];

    /**
     * Relationship: History belongs to Approval Flow
     */
    public function approvalFlow(): BelongsTo
    {
        return $this->belongsTo(ApprovalFlow::class);
    }

    /**
     * Relationship: History belongs to User (approver)
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Relationship: History belongs to Role
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Scope: Get pending approvals
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope: Get approved
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope: Get rejected
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    /**
     * Scope: By module
     */
    public function scopeByModule($query, string $moduleName)
    {
        return $query->where('module_name', $moduleName);
    }

    /**
     * Scope: By transaction
     */
    public function scopeByTransaction($query, string $transactionUuid)
    {
        return $query->where('transaction_uuid', $transactionUuid);
    }

    /**
     * Get all histories for a transaction
     */
    public static function getTransactionHistories(string $transactionUuid): \Illuminate\Database\Eloquent\Collection
    {
        return self::byTransaction($transactionUuid)
            ->orderBy('level_order', 'asc')
            ->with(['approver', 'role', 'approvalFlow'])
            ->get();
    }

    /**
     * Get current pending approval for transaction
     */
    public static function getCurrentPending(string $transactionUuid): ?self
    {
        return self::byTransaction($transactionUuid)
            ->pending()
            ->orderBy('level_order', 'asc')
            ->first();
    }

    /**
     * Get approval duration in hours
     */
    public function getApprovalDurationAttribute(): ?float
    {
        if (!$this->approved_at) {
            return null;
        }

        return $this->created_at->diffInHours($this->approved_at, true);
    }

    /**
     * Check if approval is overdue
     */
    public function isOverdue(): bool
    {
        if ($this->status !== 'pending' || !$this->approvalFlow || !$this->approvalFlow->sla_hours) {
            return false;
        }

        $deadline = $this->created_at->addHours($this->approvalFlow->sla_hours);
        return Carbon::now()->isAfter($deadline);
    }

    /**
     * Get remaining time for approval (in hours)
     */
    public function getRemainingHoursAttribute(): ?float
    {
        if ($this->status !== 'pending' || !$this->approvalFlow || !$this->approvalFlow->sla_hours) {
            return null;
        }

        $deadline = $this->created_at->addHours($this->approvalFlow->sla_hours);
        $remaining = Carbon::now()->diffInHours($deadline, false);

        return $remaining > 0 ? $remaining : 0;
    }

    /**
     * Get status badge color
     */
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending' => 'warning',
            'approved' => 'success',
            'rejected' => 'danger',
            'revision' => 'info',
            default => 'secondary',
        };
    }

    /**
     * Get status label
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending' => 'Menunggu Approval',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            'revision' => 'Revisi',
            default => 'Unknown',
        };
    }
}
