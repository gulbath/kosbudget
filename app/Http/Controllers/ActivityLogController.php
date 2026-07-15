<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function __construct(
        protected ActivityLogService $activityLogService
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'module', 'action', 'date_from', 'date_to']);
        $logs = $this->activityLogService->getPaginatedLogs(Auth::id(), $filters);

        // For filter dropdowns
        $modules = ['Wallet', 'Category', 'Income', 'Expense', 'Budget', 'FinancialGoal', 'Bills', 'RecurringTransaction', 'Profile', 'Authentication'];
        $actions = ['create', 'update', 'delete', 'login', 'logout'];

        return view('activity_logs.index', compact('logs', 'modules', 'actions'));
    }

    public function show(int $id): View
    {
        $log = $this->activityLogService->getLogDetail($id, Auth::id());
        if (!$log) {
            abort(404);
        }

        return view('activity_logs.show', compact('log'));
    }
}
