<?php

namespace App\Services;

use App\Models\ApprovalFlow;
use App\Models\ApprovalHistory;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ApprovalService
{
    protected NotificationService $notificationService;
    protected ActivityLogService $activityLogService;

    public function __construct(
        NotificationService $notificationService,
        ActivityLogService $activityLogService
    ) {
        $this->notificationService = $notificationService;
        $this->activityLogService = $activityLogService;
    }

    /**
     * Initialize approval flow for a transaction
     * Dipanggil saat transaksi pertama kali disubmit
     */
    public function initializeApprovalFlow(string $transactionUuid, string $moduleName, User $submitter): bool
    {
        try {
            DB::beginTransaction();

            // Get all active approval flows for this module
            $flows = ApprovalFlow::getFlowsForModule($moduleName);

            if ($flows->isEmpty()) {
                throw new \Exception("Tidak ada approval flow yang dikonfigurasi untuk modul: {$moduleName}");
            }

            // Create approval history for each level
            foreach ($flows as $flow) {
                ApprovalHistory::create([
                    'transaction_uuid' => $transactionUuid,
                    'module_name' => $moduleName,
                    'approval_flow_id' => $flow->id,
                    'level_order' => $flow->level_order,
                    'role_id' => $flow->role_id,
                    'status' => $flow->level_order === 1 ? 'pending' : 'pending', // First level is active
                ]);
            }

            // Send notification to first level approvers
            $firstFlow = $flows->first();
            $this->notifyApprovers($firstFlow, $transactionUuid, $moduleName);

            // Log activity
            $this->activityLogService->log(
                action: 'initiate_approval',
                module: $moduleName,
                description: "Approval flow initiated for {$moduleName}",
                model: null,
                properties: ['transaction_uuid' => $transactionUuid]
            );

            DB::commit();
            return true;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Failed to initialize approval flow: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get current approval level for a transaction
     */
    public function getCurrentLevel(string $transactionUuid): ?ApprovalHistory
    {
        return ApprovalHistory::getCurrentPending($transactionUuid);
    }

    /**
     * Approve current level and move to next
     */
    public function approve(
        string $transactionUuid,
        User $approver,
        ?string $note = null
    ): array {
        try {
            DB::beginTransaction();

            // Get current pending approval
            $currentHistory = $this->getCurrentLevel($transactionUuid);

            if (!$currentHistory) {
                throw new \Exception("No pending approval found for this transaction");
            }

            // Verify approver has the correct role (Super Admin bypasses role check)
            if (!$approver->isSuperAdmin() && !$approver->hasRole($currentHistory->role->name)) {
                throw new \Exception("User does not have permission to approve at this level");
            }

            // Update current history
            $currentHistory->update([
                'status' => 'approved',
                'approved_by' => $approver->id,
                'approved_at' => now(),
                'note' => $note,
            ]);

            // Log activity
            $this->activityLogService->log(
                action: 'approve',
                module: $currentHistory->module_name,
                description: "Approved at level {$currentHistory->level_order}",
                model: null,
                properties: ['transaction_uuid' => $transactionUuid, 'note' => $note]
            );

            // Check if there's a next level
            $nextFlow = $currentHistory->approvalFlow->getNextLevel();

            if ($nextFlow) {
                // There's a next level, activate it
                $nextHistory = ApprovalHistory::byTransaction($transactionUuid)
                    ->where('level_order', $nextFlow->level_order)
                    ->first();

                if ($nextHistory) {
                    $nextHistory->update(['status' => 'pending']);
                    
                    // Notify next level approvers
                    $this->notifyApprovers($nextFlow, $transactionUuid, $currentHistory->module_name);
                }

                DB::commit();

                return [
                    'success' => true,
                    'message' => 'Approved and sent to next level',
                    'is_final' => false,
                    'next_level' => $nextFlow->level_order,
                    'next_role' => $nextFlow->role->display_name,
                ];
            } else {
                // This is the final level
                DB::commit();

                return [
                    'success' => true,
                    'message' => 'Final approval completed',
                    'is_final' => true,
                ];
            }

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Failed to approve: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Reject current level
     */
    public function reject(
        string $transactionUuid,
        User $rejector,
        string $note
    ): array {
        try {
            DB::beginTransaction();

            // Get current pending approval
            $currentHistory = $this->getCurrentLevel($transactionUuid);

            if (!$currentHistory) {
                throw new \Exception("No pending approval found for this transaction");
            }

            // Verify rejector has the correct role (Super Admin bypasses role check)
            if (!$rejector->isSuperAdmin() && !$rejector->hasRole($currentHistory->role->name)) {
                throw new \Exception("User does not have permission to reject at this level");
            }

            // Update current history
            $currentHistory->update([
                'status' => 'rejected',
                'approved_by' => $rejector->id,
                'rejected_at' => now(),
                'note' => $note,
            ]);

            // Mark all other pending histories as rejected too
            ApprovalHistory::byTransaction($transactionUuid)
                ->pending()
                ->where('id', '!=', $currentHistory->id)
                ->update(['status' => 'rejected']);

            // Log activity
            $this->activityLogService->log(
                action: 'reject',
                module: $currentHistory->module_name,
                description: "Rejected at level {$currentHistory->level_order}",
                model: null,
                properties: ['transaction_uuid' => $transactionUuid, 'note' => $note]
            );

            // Notify submitter about rejection
            // TODO: Implement notification to submitter

            DB::commit();

            return [
                'success' => true,
                'message' => 'Transaction rejected',
                'rejected_at_level' => $currentHistory->level_order,
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Failed to reject: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Request revision
     */
    public function requestRevision(
        string $transactionUuid,
        User $requester,
        string $note
    ): array {
        try {
            DB::beginTransaction();

            $currentHistory = $this->getCurrentLevel($transactionUuid);

            if (!$currentHistory) {
                throw new \Exception("No pending approval found for this transaction");
            }

            if (!$requester->isSuperAdmin() && !$requester->hasRole($currentHistory->role->name)) {
                throw new \Exception("User does not have permission to request revision at this level");
            }

            $currentHistory->update([
                'status' => 'revision',
                'approved_by' => $requester->id,
                'note' => $note,
            ]);

            // Reset all approvals back to pending
            ApprovalHistory::byTransaction($transactionUuid)
                ->update(['status' => 'pending']);

            // Set first level to pending
            $firstHistory = ApprovalHistory::byTransaction($transactionUuid)
                ->orderBy('level_order', 'asc')
                ->first();

            if ($firstHistory) {
                $firstHistory->update(['status' => 'pending']);
            }

            $this->activityLogService->log(
                action: 'request_revision',
                module: $currentHistory->module_name,
                description: "Revision requested at level {$currentHistory->level_order}",
                model: null,
                properties: ['transaction_uuid' => $transactionUuid, 'note' => $note]
            );

            DB::commit();

            return [
                'success' => true,
                'message' => 'Revision requested',
                'note' => $note,
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Failed to request revision: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get approval progress for a transaction
     */
    public function getApprovalProgress(string $transactionUuid): array
    {
        $histories = ApprovalHistory::getTransactionHistories($transactionUuid);
        
        $total = $histories->count();
        $approved = $histories->where('status', 'approved')->count();
        $pending = $histories->where('status', 'pending')->count();
        $rejected = $histories->where('status', 'rejected')->count();

        $percentage = $total > 0 ? ($approved / $total) * 100 : 0;

        return [
            'total_levels' => $total,
            'approved_levels' => $approved,
            'pending_levels' => $pending,
            'rejected_levels' => $rejected,
            'percentage' => round($percentage, 2),
            'current_level' => $this->getCurrentLevel($transactionUuid)?->level_order,
            'is_completed' => $approved === $total,
            'is_rejected' => $rejected > 0,
            'histories' => $histories,
        ];
    }

    /**
     * Check if user can approve this transaction
     */
    public function canUserApprove(string $transactionUuid, User $user): bool
    {
        $currentHistory = $this->getCurrentLevel($transactionUuid);

        if (!$currentHistory) {
            return false;
        }

        // Super Admin can approve at any level
        return $user->isSuperAdmin() || $user->hasRole($currentHistory->role->name);
    }

    /**
     * Get pending approvals for a user
     */
    public function getPendingApprovalsForUser(User $user, ?string $moduleName = null): \Illuminate\Database\Eloquent\Collection
    {
        $roleIds = $user->roles->pluck('id');

        $query = ApprovalHistory::pending()
            ->whereIn('role_id', $roleIds)
            ->with(['approvalFlow', 'role']);

        if ($moduleName) {
            $query->byModule($moduleName);
        }

        return $query->get();
    }

    /**
     * Notify approvers for a specific flow level
     */
    protected function notifyApprovers(ApprovalFlow $flow, string $transactionUuid, string $moduleName): void
    {
        // Get all users with the required role
        $users = User::whereHas('roles', function ($query) use ($flow) {
            $query->where('roles.id', $flow->role_id);
        })->get();

        foreach ($users as $user) {
            $this->notificationService->create(
                user: $user,
                type: 'info',
                title: 'Approval Pending',
                message: "You have a pending approval for {$moduleName} at level {$flow->level_order}",
                link: null
            );
        }
    }

    /**
     * Get approval statistics for a role
     */
    public function getApprovalStatistics(?int $roleId = null, ?string $moduleName = null): array
    {
        $query = ApprovalHistory::query();

        if ($roleId) {
            $query->where('role_id', $roleId);
        }

        if ($moduleName) {
            $query->byModule($moduleName);
        }

        $total = $query->count();
        $approved = (clone $query)->approved()->count();
        $rejected = (clone $query)->rejected()->count();
        $pending = (clone $query)->pending()->count();

        // Average approval time (in hours)
        $avgApprovalTime = (clone $query)
            ->approved()
            ->whereNotNull('approved_at')
            ->get()
            ->avg(function ($history) {
                return $history->created_at->diffInHours($history->approved_at);
            });

        return [
            'total' => $total,
            'approved' => $approved,
            'rejected' => $rejected,
            'pending' => $pending,
            'avg_approval_time_hours' => round($avgApprovalTime ?? 0, 2),
        ];
    }
}
