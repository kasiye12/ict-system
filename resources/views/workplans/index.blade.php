@extends('layouts.app')

@section('title', 'Work Plans')
@section('header', 'ICT Work Plans')

@section('content')
<div class="space-y-6 animate-fade-in">
    
    <div class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">
        <div class="min-w-0">
            <h2 class="text-lg font-bold tracking-tight text-slate-900">Work plan register</h2>
            <p class="mt-1 max-w-2xl text-sm leading-6 text-slate-500">Plan, assign and monitor weekly, monthly, quarterly and yearly ICT activities.</p>
        </div>
        <a href="{{ route('workplans.create') }}" class="btn-primary w-full shrink-0 sm:w-auto px-6 py-2.5">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            New Work Plan
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="whitespace-nowrap px-5 py-4 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">Period</th>
                        <th class="whitespace-nowrap px-5 py-4 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">Type</th>
                        <th class="whitespace-nowrap px-5 py-4 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">Activities</th>
                        <th class="whitespace-nowrap px-5 py-4 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">Status</th>
                        <th class="whitespace-nowrap px-5 py-4 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">Created By</th>
                        <th class="whitespace-nowrap px-5 py-4 text-right text-[11px] font-bold uppercase tracking-wider text-slate-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($plans as $plan)
                    <tr class="transition-colors hover:bg-slate-50">
                        <td class="whitespace-nowrap px-5 py-4">
                            <div class="text-sm font-medium text-gray-900">{{ $plan->period_start->format('M d, Y') }}</div>
                            <div class="text-xs text-gray-500">to {{ $plan->period_end->format('M d, Y') }}</div>
                        </td>
                        <td class="whitespace-nowrap px-5 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-brand-100 text-brand-800">
                                {{ ucfirst($plan->period_type) }}
                            </span>
                        </td>
                        <td class="whitespace-nowrap px-5 py-4 text-sm font-medium text-slate-800">{{ $plan->activities_count }}</td>
                        <td class="whitespace-nowrap px-5 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $plan->status === 'approved' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ ucfirst($plan->status) }}
                            </span>
                        </td>
                        <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-500">{{ $plan->creator?->name ?? 'System' }}</td>
                        <td class="whitespace-nowrap px-5 py-4 text-right text-sm font-semibold">
                            <a href="{{ route('workplans.show', $plan) }}" class="text-brand-600 hover:text-brand-900 font-medium">Manage</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No work plans yet</h3>
                            <p class="mt-1 text-sm text-gray-500">Create your first plan to start tracking ICT activities.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($plans->hasPages())
        <div class="border-t border-slate-100 bg-slate-50 px-5 py-4">
            {{ $plans->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
