<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class NotificationController extends Controller
{
    public function __construct(
        protected NotificationService $notificationService
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['search', 'type']);
        $notifications = $this->notificationService->getPaginated(Auth::id(), $filters);

        $types = ['budget', 'bill', 'goal', 'income', 'expense', 'wallet', 'system', 'recurring', 'security'];

        return view('notifications.index', compact('notifications', 'types'));
    }

    public function markAsRead(int $id): RedirectResponse
    {
        $this->notificationService->markAsRead($id, Auth::id());
        return redirect()->back();
    }

    public function markAllAsRead(): RedirectResponse
    {
        $this->notificationService->markAllAsRead(Auth::id());
        return redirect()->back()->with('success', 'Semua notifikasi telah ditandai dibaca.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->notificationService->delete($id, Auth::id());
        return redirect()->back()->with('success', 'Notifikasi dihapus.');
    }
}
