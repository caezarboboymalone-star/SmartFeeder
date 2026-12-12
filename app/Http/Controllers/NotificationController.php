<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;

class NotificationController extends Controller
{
    public function index()
    {
        $ownerId = Auth::id();

        $notifications = Notification::where('owner_id', $ownerId)
            ->orderByDesc('created_at')
            ->paginate(10);

        $unreadCount = Notification::where('owner_id', $ownerId)
            ->where('is_read', false)
            ->count();

        return view('notifications.index', compact(
            'notifications',
            'unreadCount'
        ));
    }

    /**
     * Return notifications created after the browser's last known ID.
     * Only notifications belonging to the authenticated user are returned.
     */
    public function poll(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'after_id' => 'nullable|integer|min:0',
        ]);

        $ownerId = Auth::id();
        $afterId = (int) ($validated['after_id'] ?? 0);

        $newNotifications = Notification::where('owner_id', $ownerId)
            ->where('notification_id', '>', $afterId)
            ->orderBy('notification_id')
            ->limit(20)
            ->get([
                'notification_id',
                'title',
                'message',
                'type',
                'is_read',
                'created_at',
            ]);

        $latestId = $newNotifications->isNotEmpty()
            ? (int) $newNotifications->last()->notification_id
            : $afterId;

        $unreadCount = Notification::where('owner_id', $ownerId)
            ->where('is_read', false)
            ->count();

        return response()->json([
            'success' => true,
            'notifications' => $newNotifications,
            'latest_id' => $latestId,
            'unread_count' => $unreadCount,
        ]);
    }

    public function markAsRead($id)
    {
        $notification = Notification::where('notification_id', $id)
            ->where('owner_id', Auth::id())
            ->firstOrFail();

        $notification->update([
            'is_read' => true,
        ]);

        return redirect()->route('notifications.index')
            ->with('success', 'Notification marked as read.');
    }

    public function markAllAsRead()
    {
        Notification::where('owner_id', Auth::id())
            ->where('is_read', false)
            ->update([
                'is_read' => true,
            ]);

        return redirect()->route('notifications.index')
            ->with('success', 'All notifications marked as read.');
    }
}
