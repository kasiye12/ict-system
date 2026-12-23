@extends('layouts.app')
@section('title', 'Backup History')
@section('header', 'Backup History')

@section('content')
<div class="max-w-4xl mx-auto space-y-6 animate-fade-in">
    
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Stored Backups</h3>
                <p class="text-sm text-gray-500">Note: Downloading a fresh backup automatically saves it here.</p>
            </div>
            <a href="{{ route('settings.index') }}" class="text-sm text-brand-600 hover:underline">← Back to Settings</a>
        </div>
        
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">File Name</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Size</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($backups as $backup)
                <tr>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $backup['name'] }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $backup['size'] }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $backup['date'] }}</td>
                    <td class="px-6 py-4 text-right text-sm">
                        <a href="{{ route('settings.backups.download', $backup['name']) }}" class="text-brand-600 hover:text-brand-900 font-medium mr-3">Download</a>
                        <form method="POST" action="{{ route('settings.backups.delete', $backup['name']) }}" class="inline" onsubmit="return confirm('Delete this backup?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-6 py-8 text-center text-gray-500">No backups found. Generate one to get started.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
