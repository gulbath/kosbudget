<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Models\Notification;
use Illuminate\Pagination\LengthAwarePaginator;

class NotificationRepository
{
    public function getPaginated(int $userId, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Notification::where('user_id', $userId)
            ->orderBy('is_read', 'asc')
            ->orderByDesc('created_at');

        if (!empty($filters['search'])) {
            $query->where(function($q) use ($filters) {
                $q->where('title', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('message', 'like', '%' . $filters['search'] . '%');
            });
        }
        
        if (!empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        return $query->paginate($perPage)->withQueryString();
    }
    
    public function getUnreadCount(int $userId): int
    {
        return Notification::where('user_id', $userId)->where('is_read', false)->count();
    }
    
    public function getLatest(int $userId, int $limit = 5)
    {
        return Notification::where('user_id', $userId)
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();
    }

    public function findByIdAndUser(int $id, int $userId): ?Notification
    {
        return Notification::where('id', $id)->where('user_id', $userId)->first();
    }

    public function create(array $data): Notification
    {
        return Notification::create($data);
    }
    
    public function markAsRead(Notification $notification): bool
    {
        return $notification->update(['is_read' => true]);
    }

    public function markAllAsRead(int $userId): int
    {
        return Notification::where('user_id', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);
    }
    
    public function delete(Notification $notification): bool
    {
        return $notification->delete();
    }
}
