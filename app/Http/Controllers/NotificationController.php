<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $notifications = $user->unreadNotifications()->latest()->take(10)->get();

        return response()->json([
            'count' => $user->unreadNotifications()->count(),
            'notifications' => $notifications->map(fn ($notification) => [
                'id' => $notification->id,
                'title' => $notification->data['title'] ?? 'System Alert',
                'message' => $notification->data['message'] ?? '',
                'url' => $notification->data['url'] ?? '#',
                'time' => $notification->created_at?->diffForHumans(),
                'type' => $notification->data['type'] ?? 'info',
                'unread' => is_null($notification->read_at),
            ])->values(),
        ]);
    }

    public function listAll()
    {
        // The morphMany relationship guarantees that employees only see their own records.
        $notifications = auth()->user()->notifications()->latest()->paginate(20);
        return view('notifications.index', compact('notifications'));
    }

    public function markAsRead(Request $request, string $id)
    {
        $notification = auth()->user()->notifications()->whereKey($id)->first();
        if ($notification) $notification->markAsRead();

        if ($request->expectsJson()) return response()->json(['success' => true]);
        return back()->with('success', 'Notification marked as read.');
    }

    public function markAllAsRead(Request $request)
    {
        auth()->user()->unreadNotifications()->update(['read_at' => now()]);

        if ($request->expectsJson()) return response()->json(['success' => true]);
        return back()->with('success', 'All your notifications have been marked as read.');
    }

    public function destroy(string $id)
    {
        // Never look up a notification outside the current user's relationship.
        auth()->user()->notifications()->whereKey($id)->delete();
        return back()->with('success', 'Notification deleted.');
    }
}
