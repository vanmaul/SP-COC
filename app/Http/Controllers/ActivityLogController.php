<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Exports\ActivityLogExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::with('user');

        if ($request->filled('search')) {
            $query->where('description', 'like', "%{$request->search}%");
        }

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        $logs = $query->latest()->paginate(20);

        return view('laporan.activity-log', compact('logs'));
    }

    public function export(Request $request)
    {
        $filters = $request->only(['date_from', 'date_to', 'action']);
        return Excel::download(new ActivityLogExport($filters), 'activity-log-' . date('YmdHis') . '.xlsx');
    }
}
