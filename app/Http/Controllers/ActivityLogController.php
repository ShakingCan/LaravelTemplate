<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Setting;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {

            $metrics = [
            'Total Logs' => ActivityLog::count(),
            'Today' => ActivityLog::whereDate('created_at', today())->count(),
            'Member & Officer Logs' => ActivityLog::whereIn('module', ['Members', 'Officers'])->count(),
            'System & Settings' => ActivityLog::whereNotIn('module', ['Members', 'Officers'])->count(),
            ];
        $filters = $request->only(['module', 'q', 'from', 'to']);

        $query = ActivityLog::with('user')
            ->when(!empty($filters['module']), fn ($q) => $q->where('module', $filters['module']))
            ->when(!empty($filters['q']), function ($q) use ($filters) {
                $term = '%' . $filters['q'] . '%';
                $q->where(function ($sub) use ($term) {
                    $sub->where('description', 'like', $term)
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $term));
                });
            })
            ->when(!empty($filters['from']), fn ($q) => $q->whereDate('created_at', '>=', $filters['from']))
            ->when(!empty($filters['to']), fn ($q) => $q->whereDate('created_at', '<=', $filters['to']))
            ->latest('created_at')
            ->latest('id');

        $modules = ActivityLog::query()
            ->whereNotNull('module')
            ->where('module', '!=', '')
            ->distinct()
            ->orderBy('module')
            ->pluck('module');

        $perPage = method_exists(Setting::class, 'perPage') ? Setting::perPage() : 25;

       return view('admin.activity-logs.index', [
            'logs' => $query->paginate($perPage)->withQueryString(),
            'modules' => $modules,
            'filters' => $filters,
            'metrics' => $metrics,
        ]);
    }
}