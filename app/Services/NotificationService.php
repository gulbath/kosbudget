<?php
declare(strict_types=1);

namespace App\Services;

use App\Repositories\NotificationRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\Notification;

class NotificationService
{
    public function __construct(
        protected NotificationRepository $notificationRepository
    ) {}

    public function getPaginated(int $userId, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->notificationRepository->getPaginated($userId, $filters, $perPage);
    }
    
    public function getUnreadCount(int $userId): int
    {
        return $this->notificationRepository->getUnreadCount($userId);
    }
    
    public function getLatest(int $userId, int $limit = 5)
    {
        return $this->notificationRepository->getLatest($userId, $limit);
    }

    public function create(int $userId, string $type, string $title, string $message, ?string $icon = null, ?string $color = null, ?string $actionUrl = null): Notification
    {
        return $this->notificationRepository->create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'icon' => $icon,
            'color' => $color,
            'action_url' => $actionUrl,
        ]);
    }
    
    public function markAsRead(int $id, int $userId): bool
    {
        $notification = $this->notificationRepository->findByIdAndUser($id, $userId);
        if ($notification) {
            return $this->notificationRepository->markAsRead($notification);
        }
        return false;
    }
    
    public function markAllAsRead(int $userId): int
    {
        return $this->notificationRepository->markAllAsRead($userId);
    }
    
    public function delete(int $id, int $userId): bool
    {
        $notification = $this->notificationRepository->findByIdAndUser($id, $userId);
        if ($notification) {
            return $this->notificationRepository->delete($notification);
        }
        return false;
    }
}
