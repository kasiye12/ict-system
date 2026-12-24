<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = auth()->user()->unreadNotifications()->take(10)->get();
        $count = auth()->user()->unreadNotifications()->count();

        return response()->json([
            'count' => $count,
            'notifications' => $notifications->map(function ($notif) {
                return [
                    'id' => $notif->id,
                    'title' => $notif->data['title'] ?? 'System Alert',
                    'message' => $notif->data['message'] ?? '',
                    'url' => $notif->data['url'] ?? '#',
                    'time' => $notif->created_at->diffForHumans(),
                    'type' => $notif->data['type'] ?? (str_contains(strtolower($notif->data['title'] ?? ''), 'stock') ? 'warning' : 'info'),
                    'unread' => is_null($notif->read_at)
                ];
            })
        ]);
    }

    public function listAll()
    {
        $notifications = auth()->user()->notifications()->paginate(20);
        return view('notifications.index', compact('notifications'));
    }

    public function markAsRead($id)
    {
        $notification = auth()->user()->notifications()->find($id);
        if ($notification) {
            $notification->markAsRead();
        }
        return response()->json(['success' => true]);
    }

    public function markAllAsRead()
    {
        auth()->user()->unreadNotifications->markAsRead();
        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
        $notification = auth()->user()->notifications()->find($id);
        if ($notification) {
            $notification->delete();
        }
        return back()->with('success', 'Notification deleted.');
    }
}
