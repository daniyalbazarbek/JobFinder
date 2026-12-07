<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function __construct(protected NotificationService $notifications) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $filter = $request->string('filter')->toString() === 'unread' ? 'unread' : 'all';

        return view('notifications.index', [
            'notifications' => $this->notifications->getNotificationsFor($user, 20, $filter === 'unread'),
            'filter' => $filter,
            'unreadCount' => $this->notifications->unreadCountFor($user),
        ]);
    }

    public function markAsRead(Request $request, string $notification): RedirectResponse|JsonResponse
    {
        $user = $request->user();

        abort_unless($this->notifications->existsForUser($user, $notification), 404);

        $this->notifications->markAsRead($user, $notification);

        if ($request->wantsJson()) {
            return response()->json([
                'unread_count' => $this->notifications->unreadCountFor($user),
                'message' => trans('notifications.marked_read'),
            ]);
        }

        return back()->with('success', trans('notifications.marked_read'));
    }

    public function markAllAsRead(Request $request): RedirectResponse|JsonResponse
    {
        $user = $request->user();

        $this->notifications->markAllAsRead($user);

        if ($request->wantsJson()) {
            return response()->json([
                'unread_count' => 0,
                'message' => trans('notifications.marked_all_read'),
            ]);
        }

        return back()->with('success', trans('notifications.marked_all_read'));
    }

    public function recent(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'unread_count' => $this->notifications->unreadCountFor($user),
            'notifications' => $this->notifications
                ->getRecentFor($user)
                ->map(fn (DatabaseNotification $notification) => $this->payload($notification))
                ->values(),
        ]);
    }

    public function unreadCount(Request $request): JsonResponse
    {
        return response()->json([
            'count' => $this->notifications->unreadCountFor($request->user()),
        ]);
    }

    public function open(Request $request, string $notification): RedirectResponse
    {
        $user = $request->user();
        $model = $this->notifications->findForUser($user, $notification);

        abort_unless($model !== null, 404);

        $this->notifications->markAsRead($user, $notification);

        return redirect()->to($model->data['url'] ?? route('notifications.index'));
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(DatabaseNotification $notification): array
    {
        $data = $notification->data;

        return [
            'id' => $notification->id,
            'kind' => $data['kind'] ?? 'application_status',
            'title' => $data['title'] ?? __('notifications.title'),
            'message' => $data['message'] ?? '',
            'preview' => $data['preview'] ?? null,
            'url' => route('notifications.open', $notification->id),
            'read' => $notification->read_at !== null,
            'time' => $notification->created_at?->diffForHumans(),
            'created_at' => $notification->created_at?->toIso8601String(),
        ];
    }
}
