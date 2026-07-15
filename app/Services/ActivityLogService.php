<?php
declare(strict_types=1);

namespace App\Services;

use App\Repositories\ActivityLogRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\ActivityLog;

class ActivityLogService
{
    public function __construct(
        protected ActivityLogRepository $activityLogRepository
    ) {}

    public function getPaginatedLogs(int $userId, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->activityLogRepository->getPaginated($userId, $filters, $perPage);
    }
    
    public function getLogDetail(int $id, int $userId): ?ActivityLog
    {
        return $this->activityLogRepository->findByIdAndUser($id, $userId);
    }

    public function createLog(int $userId, string $module, string $action, string $description, ?array $oldData = null, ?array $newData = null): void
    {
        $this->activityLogRepository->create([
            'user_id' => $userId,
            'module' => $module,
            'action' => $action,
            'description' => $description,
            'old_data' => $oldData,
            'new_data' => $newData,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
