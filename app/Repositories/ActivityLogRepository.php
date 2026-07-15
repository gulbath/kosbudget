<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Models\ActivityLog;
use Illuminate\Pagination\LengthAwarePaginator;

class ActivityLogRepository
{
    public function getPaginated(int $userId, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = ActivityLog::where('user_id', $userId)
            ->orderByDesc('created_at');

        if (!empty($filters['search'])) {
            $query->where('description', 'like', '%' . $filters['search'] . '%');
        }
        if (!empty($filters['module'])) {
            $query->where('module', $filters['module']);
        }
        if (!empty($filters['action'])) {
            $query->where('action', $filters['action']);
        }
        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        return $query->paginate($perPage)->withQueryString();
    }
    
    public function findByIdAndUser(int $id, int $userId): ?ActivityLog
    {
        return ActivityLog::where('id', $id)->where('user_id', $userId)->first();
    }

    public function create(array $data): ActivityLog
    {
        return ActivityLog::create($data);
    }
}
