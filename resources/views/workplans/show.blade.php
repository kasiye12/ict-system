@extends('layouts.app')

@section('title', 'Manage Work Plan')
@section('header', ucfirst($workplan->period_type) . ' Plan: ' . $workplan->period_start->format('M d') . ' - ' . $workplan->period_end->format('M d, Y'))

@section('content')
<div class="max-w-6xl mx-auto space-y-6 animate-fade-in">
    
    <!-- Add Activity Form -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50">
            <h3 class="text-lg font-semibold text-gray-900">Add New Activity</h3>
        </div>
        <div class="p-6">
            <form method="POST" action="{{ route('workplans.activities.store', $workplan) }}" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                @csrf
                <div class="md:col-span-4">
                    <label class="label-text">Activity Title</label>
                    <input name="title" required class="input-field" placeholder="e.g. Install CCTV at Gate 2">
                </div>
                <div class="md:col-span-3">
                    <label class="label-text">Category</label>
                    <select name="activity_category_id" class="input-field">
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-3">
                    <label class="label-text">Assign To</label>
                    <select name="assigned_to" class="input-field">
                        <option value="">Unassigned</option>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <button type="submit" class="btn-primary h-[46px]">Add</button>
                </div>
                <div class="md:col-span-4">
                    <label class="label-text">Expected Result / Target</label>
                    <input name="expected_result" class="input-field" placeholder="e.g. 4 cameras operational">
                </div>
                <div class="md:col-span-3">
                    <label class="label-text">Deadline</label>
                    <input type="date" name="deadline" class="input-field">
                </div>
                <div class="md:col-span-3">
                    <label class="label-text">Priority</label>
                    <select name="priority" class="input-field">
                        @foreach(['low', 'medium', 'high', 'urgent'] as $p)
                            <option value="{{ $p }}" @selected($p === 'medium')>{{ ucfirst($p) }}</option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>
    </div>

    <!-- Activity Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Ref</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Activity</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Assignee</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Deadline</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Progress</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Update</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($workplan->activities as $act)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-gray-500">{{ $act->reference_no }}</td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">{{ $act->title }}</div>
                            <div class="text-xs text-gray-500">{{ $act->category->name }} · {{ ucfirst($act->priority) }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $act->assignee->name ?? 'Unassigned' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $act->deadline?->format('M d, Y') ?? '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $colors = [
                                    'planned' => 'bg-gray-100 text-gray-800',
                                    'in_progress' => 'bg-blue-100 text-blue-800',
                                    'completed' => 'bg-green-100 text-green-800',
                                    'delayed' => 'bg-red-100 text-red-800',
                                    'on_hold' => 'bg-orange-100 text-orange-800',
                                    'cancelled' => 'bg-gray-100 text-gray-500 line-through',
                                ];
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $colors[$act->status] ?? '' }}">
                                {{ ucwords(str_replace('_', ' ', $act->status)) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <div class="w-full bg-gray-200 rounded-full h-2.5 max-w-[100px] mx-auto">
                                <div class="bg-brand-600 h-2.5 rounded-full" style="width: {{ $act->progress_pct }}%"></div>
                            </div>
                            <span class="text-xs text-gray-500 mt-1 block">{{ $act->progress_pct }}%</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <!-- Update Progress Inline Form -->
                            <form method="POST" action="{{ route('workplans.activities.update', [$workplan, $act]) }}" class="flex items-center gap-2 justify-end">
                                @csrf @method('PUT')
                                <input type="number" name="progress_pct" value="{{ $act->progress_pct }}" min="0" max="100" class="w-16 rounded border-gray-300 text-sm px-2 py-1">
                                <select name="status" class="rounded border-gray-300 text-sm px-2 py-1">
                                    @foreach(['planned','in_progress','completed','delayed','on_hold','cancelled'] as $s)
                                        <option value="{{ $s }}" @selected($act->status===$s)>{{ ucfirst($s) }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="text-brand-600 hover:text-brand-900 font-bold p-1">↵</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-sm text-gray-500">No activities added to this plan yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
