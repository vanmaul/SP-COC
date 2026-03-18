<?php

namespace App\Http\Controllers;

use App\Models\ApprovalFlow;
use App\Models\Role;
use App\Services\ApprovalService;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApprovalFlowController extends Controller
{
    protected ApprovalService $approvalService;
    protected ActivityLogService $activityLogService;

    public function __construct(
        ApprovalService $approvalService,
        ActivityLogService $activityLogService
    ) {
        $this->approvalService = $approvalService;
        $this->activityLogService = $activityLogService;
    }

    /**
     * Display approval flow configuration
     */
    public function index()
    {
        $modules = [
            'surat_permintaan' => 'Surat Permintaan',
            'surat_pembelian' => 'Surat Pembelian',
            'surat_jalan' => 'Surat Jalan',
        ];

        $flows = ApprovalFlow::with('role')
            ->orderBy('module_name')
            ->orderBy('level_order')
            ->get()
            ->groupBy('module_name');

        $statistics = [];
        foreach ($modules as $key => $label) {
            $statistics[$key] = $this->approvalService->getApprovalStatistics(null, $key);
        }

        return view('approval-flows.index', compact('flows', 'modules', 'statistics'));
    }

    /**
     * Show form to create/edit approval flow for a module
     */
    public function edit(string $moduleName)
    {
        $moduleLabels = [
            'surat_permintaan' => 'Surat Permintaan',
            'surat_pembelian' => 'Surat Pembelian',
            'surat_jalan' => 'Surat Jalan',
        ];

        $moduleLabel = $moduleLabels[$moduleName] ?? $moduleName;

        $flows = ApprovalFlow::byModule($moduleName)
            ->active()
            ->ordered()
            ->with('role')
            ->get();

        $roles = Role::all();

        return view('approval-flows.edit', compact('moduleName', 'moduleLabel', 'flows', 'roles'));
    }

    /**
     * Update approval flow configuration
     */
    public function update(Request $request, string $moduleName)
    {
        $request->validate([
            'flows' => 'required|array|min:1',
            'flows.*.role_id' => 'required|exists:roles,id',
            'flows.*.is_optional' => 'boolean',
            'flows.*.sla_hours' => 'nullable|integer|min:1',
            'flows.*.description' => 'nullable|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            // Deactivate all existing flows for this module
            ApprovalFlow::byModule($moduleName)->update(['is_active' => false]);

            // Create new active flows
            $moduleLabels = [
                'surat_permintaan' => 'Surat Permintaan',
                'surat_pembelian' => 'Surat Pembelian',
                'surat_jalan' => 'Surat Jalan',
            ];

            foreach ($request->flows as $index => $flowData) {
                ApprovalFlow::create([
                    'module_name' => $moduleName,
                    'module_label' => $moduleLabels[$moduleName] ?? $moduleName,
                    'level_order' => $index + 1,
                    'role_id' => $flowData['role_id'],
                    'is_active' => true,
                    'is_optional' => $flowData['is_optional'] ?? false,
                    'sla_hours' => $flowData['sla_hours'] ?? null,
                    'description' => $flowData['description'] ?? null,
                ]);
            }

            // Log activity
            $this->activityLogService->log(
                action: 'update_approval_flow',
                model: 'approval_flow',
                model_id: $moduleName,
                description: "Updated approval flow for {$moduleName}",
                user_id: auth()->id()
            );

            DB::commit();

            return redirect()
                ->route('approval-flows.index')
                ->with('success', 'Approval flow berhasil diperbarui');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui approval flow: ' . $e->getMessage());
        }
    }

    /**
     * Toggle flow active status
     */
    public function toggleStatus(ApprovalFlow $approvalFlow)
    {
        try {
            $approvalFlow->update(['is_active' => !$approvalFlow->is_active]);

            $this->activityLogService->log(
                action: 'toggle_approval_flow',
                model: 'approval_flow',
                model_id: $approvalFlow->id,
                description: "Toggled approval flow status to " . ($approvalFlow->is_active ? 'active' : 'inactive'),
                user_id: auth()->id()
            );

            return redirect()
                ->back()
                ->with('success', 'Status approval flow berhasil diubah');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Gagal mengubah status: ' . $e->getMessage());
        }
    }

    /**
     * Delete approval flow
     */
    public function destroy(ApprovalFlow $approvalFlow)
    {
        try {
            $moduleName = $approvalFlow->module_name;
            $levelOrder = $approvalFlow->level_order;

            $approvalFlow->delete();

            $this->activityLogService->log(
                action: 'delete_approval_flow',
                model: 'approval_flow',
                model_id: $approvalFlow->id,
                description: "Deleted approval flow level {$levelOrder} for {$moduleName}",
                user_id: auth()->id()
            );

            return redirect()
                ->back()
                ->with('success', 'Approval flow level berhasil dihapus');

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Gagal menghapus approval flow: ' . $e->getMessage());
        }
    }

    /**
     * Get approval statistics dashboard
     */
    public function statistics()
    {
        $modules = [
            'surat_permintaan' => 'Surat Permintaan',
            'surat_pembelian' => 'Surat Pembelian',
            'surat_jalan' => 'Surat Jalan',
        ];

        $statistics = [];
        foreach ($modules as $key => $label) {
            $statistics[$key] = [
                'label' => $label,
                'overall' => $this->approvalService->getApprovalStatistics(null, $key),
            ];

            // Statistics per role
            $flows = ApprovalFlow::byModule($key)->active()->with('role')->get();
            foreach ($flows as $flow) {
                $statistics[$key]['by_role'][$flow->role->display_name] = $this->approvalService->getApprovalStatistics($flow->role_id, $key);
            }
        }

        return view('approval-flows.statistics', compact('statistics', 'modules'));
    }

    /**
     * Reorder approval flows (drag & drop)
     */
    public function reorder(Request $request, string $moduleName)
    {
        $request->validate([
            'order' => 'required|array',
            'order.*' => 'required|exists:approval_flows,id',
        ]);

        try {
            DB::beginTransaction();

            foreach ($request->order as $index => $flowId) {
                ApprovalFlow::where('id', $flowId)->update([
                    'level_order' => $index + 1
                ]);
            }

            $this->activityLogService->log(
                action: 'reorder_approval_flow',
                model: 'approval_flow',
                model_id: $moduleName,
                description: "Reordered approval flow for {$moduleName}",
                user_id: auth()->id()
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Urutan approval flow berhasil diperbarui'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah urutan: ' . $e->getMessage()
            ], 500);
        }
    }
}
