@extends('layouts.app')
@section('title', 'ERP Incidents')
@section('header', 'ERP System Management')

@section('content')
<div class="space-y-6 animate-fade-in" x-data="{ editModal: false, currentIncident: {} }">
    
    <div class="flex justify-end">
        @can('erp.export')<a href="{{ route('erp.report') }}" class="bg-gray-800 text-white px-5 py-2 rounded-lg text-sm font-medium hover:bg-gray-900 transition flex items-center gap-2">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Generate Manager Report
        </a>@endcan
    </div>

    <!-- Log New Incident Form -->
    @can('erp.create')<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Log New Incident</h3>
        <form method="POST" action="{{ route('erp.store') }}" class="grid grid-cols-1 md:grid-cols-7 gap-4 items-end">
            @csrf
            <div class="md:col-span-1">
                <label class="label-text">Department</label>
                <select name="department_id" required class="input-field">
                    <option value="">Select Dept...</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}">{{ Str::limit($dept->name, 15) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-1">
                <label class="label-text">Module</label>
                <input name="module" required class="input-field" placeholder="e.g. Finance">
            </div>
            <div class="md:col-span-1">
                <label class="label-text">Quantity</label>
                <input type="number" name="quantity" value="1" min="1" required class="input-field">
            </div>
            <div class="md:col-span-2">
                <label class="label-text">Description</label>
                <input name="description" required class="input-field" placeholder="Describe the issue...">
            </div>
            <div class="md:col-span-1">
                <label class="label-text">Reported At</label>
                <input type="datetime-local" name="reported_at" value="{{ now()->format('Y-m-d\TH:i') }}" required class="input-field">
            </div>
            <div class="md:col-span-1">
                <button type="submit" class="btn-primary h-[46px]">Log</button>
            </div>
        </form>
    </div>@endcan

    <!-- Incidents Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Department</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Module</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Description</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Reported</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($incidents as $inc)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm font-medium">{{ $inc->department->name ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-sm">{{ $inc->module }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ Str::limit($inc->description, 40) }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $inc->reported_at->format('M d, Y H:i') }}</td>
                    <td class="px-6 py-4">
                        @php
                            $colors = ['open' => 'bg-yellow-100 text-yellow-800', 'in_progress' => 'bg-blue-100 text-blue-800', 'resolved' => 'bg-green-100 text-green-800', 'closed' => 'bg-gray-100 text-gray-800'];
                        @endphp
                        <span class="px-2 py-0.5 rounded text-xs font-medium {{ $colors[$inc->status] ?? '' }}">
                            {{ ucwords(str_replace('_', ' ', $inc->status)) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        @can('erp.edit')<button @click="currentIncident = {{ $inc->toJson() }}; editModal = true" class="text-brand-600 hover:text-brand-900 font-medium text-sm">Edit / Resolve</button>@else<span class="text-xs text-gray-400">View only</span>@endcan
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Edit Modal -->
    @can('erp.edit')<div x-show="editModal" class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 backdrop-blur-sm" style="display: none;">
        <div @click.away="editModal = false" class="bg-white rounded-xl shadow-2xl w-full max-w-2xl p-6">
            <h3 class="text-xl font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Update ERP Incident</h3>
            
            <form :action="`/erp/${currentIncident.id}`" method="POST" class="space-y-4">
                @csrf @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="label-text">Department</label>
                        <select name="department_id" x-model="currentIncident.department_id" required class="input-field">
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="label-text">Module</label>
                        <input name="module" x-model="currentIncident.module" required class="input-field">
                    </div>
                    <div>
                        <label class="label-text">Quantity</label>
                        <input type="number" name="quantity" x-model="currentIncident.quantity" min="1" required class="input-field">
                    </div>
                    <div>
                        <label class="label-text">Status</label>
                        <select name="status" x-model="currentIncident.status" required class="input-field">
                            <option value="open">Open</option>
                            <option value="in_progress">In Progress</option>
                            <option value="resolved">Resolved</option>
                            <option value="closed">Closed</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="label-text">Description</label>
                    <textarea name="description" x-model="currentIncident.description" required class="input-field" rows="2"></textarea>
                </div>

                <div>
                    <label class="label-text">Solution / Resolution Notes</label>
                    <textarea name="solution" x-model="currentIncident.solution" class="input-field" rows="3" placeholder="Type the solution here..."></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" @click="editModal = false" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-6 py-2 text-sm font-medium text-white bg-brand-600 rounded-lg hover:bg-brand-700">Save Changes</button>
                </div>
            </form>
        </div>
    </div>@endcan

</div>
@endsection
