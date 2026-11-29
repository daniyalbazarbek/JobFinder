<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function __construct(protected NotificationService $notifications) {}

    public function index(Request $request): View
    {
        return view('notifications.index', [
            'notifications' => $this->notifications->getNotificationsFor($request->user()),
        ]);
    }

    public function markAsRead(Request $request, string $notification): RedirectResponse
    {
        $user = $request->user();

        abort_unless($this->notifications->existsForUser($user, $notification), 404);

        $this->notifications->markAsRead($user, $notification);

        return back()->with('status', trans('notifications.marked_read'));
    }

    public function markAllAsRead(Request $request): RedirectResponse
    {
        $this->notifications->markAllAsRead($request->user());

        return back()->with('status', trans('notifications.marked_all_read'));
    }
}
