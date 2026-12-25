@extends('layouts.app')
@section('title', 'Notification Center')
@section('header', 'Notification Center')

@section('content')
<div class="max-w-4xl mx-auto space-y-6 animate-fade-in">
    
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">All Notifications</h3>
                <p class="text-sm text-gray-500">Only you can see and manage notifications sent to your account.</p>
            </div>
            @if(auth()->user()->unreadNotifications()->exists())
            <form method="POST" action="{{ route('notifications.markAll') }}">
                @csrf
                <button type="submit" class="text-sm font-semibold text-brand-600 hover:text-brand-800 transition">Mark all as read</button>
            </form>
            @endif
        </div>
        
        <div class="divide-y divide-gray-100">
            @forelse($notifications as $notif)
            <div class="flex items-start gap-4 p-6 hover:bg-gray-50 transition {{ $notif->read_at ? 'opacity-70' : 'bg-blue-50/30' }}">
                <!-- Icon -->
                <div class="flex-shrink-0 h-10 w-10 rounded-full flex items-center justify-center 
                    {{ str_contains(strtolower($notif->data['title'] ?? ''), 'stock') ? 'bg-orange-100 text-orange-600' : 'bg-blue-100 text-blue-600' }}">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                </div>
                
                <!-- Content -->
                <div class="flex-1 min-w-0">
                    <div class="flex justify-between items-start">
                        <a href="{{ $notif->data['url'] ?? '#' }}" class="text-sm font-bold text-gray-900 hover:text-brand-600">
                            {{ $notif->data['title'] ?? 'System Alert' }}
                        </a>
                        <span class="text-xs text-gray-400 whitespace-nowrap ml-4">{{ $notif->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-sm text-gray-600 mt-1">{{ $notif->data['message'] ?? '' }}</p>
                    
                    <div class="flex gap-4 mt-2">
                        @if(!$notif->read_at)
                        <form method="POST" action="{{ route('notifications.read', $notif->id) }}">
                            @csrf
                            <button type="submit" class="text-xs font-semibold text-brand-600 hover:underline">Mark as read</button>
                        </form>
                        @endif
                        <form method="POST" action="{{ route('notifications.destroy', $notif->id) }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-red-500 hover:underline">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="p-12 text-center">
                <div class="h-16 w-16 rounded-full bg-gray-100 flex items-center justify-center mx-auto mb-4">
                    <svg class="h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900">No Notifications</h3>
                <p class="text-sm text-gray-500 mt-1">You don't have any notifications yet.</p>
            </div>
            @endforelse
        </div>
        
        @if($notifications->hasPages())
        <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
            {{ $notifications->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
