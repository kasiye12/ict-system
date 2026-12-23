@extends('layouts.app')
@section('title', 'Audit Trail')
@section('header', 'System Audit Trail')

@section('content')
<div class="space-y-6 animate-fade-in">
    
    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
        <form class="flex gap-2">
            <input name="q" value="{{ request('q') }}" placeholder="Search by model (e.g., Asset, Ticket) or action..." class="w-full max-w-md rounded-lg border-gray-300 text-sm">
            <button class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm font-medium">Search</button>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Date / Time</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">User</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Action</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Record Affected</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">IP Address</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($logs as $log)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $log->created_at->format('M d, Y H:i:s') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $log->user->name ?? 'System' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-0.5 rounded text-xs font-medium 
                            {{ $log->action === 'created' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $log->action === 'updated' ? 'bg-blue-100 text-blue-800' : '' }}
                            {{ $log->action === 'deleted' ? 'bg-red-100 text-red-800' : '' }}">
                            {{ ucfirst($log->action) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ class_basename($log->auditable_type) }} (ID: {{ $log->auditable_id }})
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-gray-500">{{ $log->ip }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">No audit logs found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $logs->links() }}</div>
</div>
@endsection
