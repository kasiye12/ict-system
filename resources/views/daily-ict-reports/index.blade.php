@extends('layouts.app')
@section('title', 'Daily ICT Reports')
@section('header', 'Daily ICT Operations Report')
@section('content')
<div class="mx-auto max-w-7xl space-y-6">
    <div>
        <h2 class="text-xl font-bold text-slate-900">Daily ICT service performance</h2>
        <p class="text-sm text-slate-500">Automatically consolidated from Help Desk tickets and Field Service work orders. No duplicate daily entry.</p>
    </div>
    <form method="GET" action="{{ route('reports.daily') }}" class="flex flex-wrap items-end gap-3 rounded-xl border bg-white p-4">
        <div><label class="mb-1 block text-xs font-semibold text-slate-600">Reporting date</label><input type="date" name="date" value="{{ $date }}" class="rounded-lg border-slate-300 text-sm"></div>
        <div><label class="mb-1 block text-xs font-semibold text-slate-600">Technician</label><select name="technician" class="rounded-lg border-slate-300 text-sm"><option value="">All technicians</option>@foreach($technicians as $person)<option value="{{ $person->id }}" @selected(($filters['technician'] ?? '') == $person->id)>{{ $person->name }}</option>@endforeach</select></div>
        <div><label class="mb-1 block text-xs font-semibold text-slate-600">Department</label><select name="department" class="rounded-lg border-slate-300 text-sm"><option value="">All departments</option>@foreach($departments as $department)<option value="{{ $department->id }}" @selected(($filters['department'] ?? '') == $department->id)>{{ $department->name }}</option>@endforeach</select></div>
        <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white">Apply filters</button>
        <a href="{{ route('reports.daily') }}" class="px-3 py-2 text-sm">Today</a>
        <a href="{{ route('reports.daily.pdf', request()->query()) }}" class="rounded-lg border px-4 py-2 text-sm font-semibold">Download PDF</a>
        <a href="{{ route('reports.daily.excel', request()->query()) }}" class="rounded-lg border px-4 py-2 text-sm font-semibold">Download Excel</a>
    </form>

    <section>
        <h3 class="mb-3 font-bold text-slate-800">Help Desk tickets</h3>
        <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
            @foreach([['Received',$summary['tickets_total']],['Resolved / closed',$summary['tickets_resolved']],['Pending / active',$summary['tickets_pending']],['Escalated',$summary['tickets_escalated']]] as [$label,$value])
            <div class="rounded-xl border bg-white p-4"><p class="text-xs font-semibold uppercase text-slate-500">{{ $label }}</p><p class="mt-1 text-2xl font-bold">{{ $value }}</p></div>
            @endforeach
        </div>
        <div class="mt-3 overflow-x-auto rounded-xl border bg-white"><table class="min-w-full text-sm"><thead class="bg-slate-50 text-left text-xs uppercase"><tr>@foreach(['Ticket','Reported','Requester','Department','Technician','Priority','Status'] as $h)<th class="px-3 py-3">{{ $h }}</th>@endforeach</tr></thead><tbody class="divide-y">
        @forelse($tickets as $t)<tr><td class="px-3 py-3 font-semibold">{{ $t->ticket_no }}</td><td class="px-3 py-3">{{ optional($t->reported_at)->format('H:i') }}</td><td class="px-3 py-3">{{ $t->requester?->name ?? '—' }}</td><td class="px-3 py-3">{{ $t->department?->name ?? '—' }}</td><td class="px-3 py-3">{{ $t->assignee?->name ?? 'Unassigned' }}</td><td class="px-3 py-3">{{ ucfirst($t->priority) }}</td><td class="px-3 py-3">{{ str_replace('_',' ',ucfirst($t->status)) }}</td></tr>
        @empty<tr><td colspan="7" class="px-4 py-6 text-center text-slate-500">No Help Desk tickets reported on this date for the selected filters.</td></tr>@endforelse
        </tbody></table></div>
    </section>

    <section>
        <h3 class="mb-3 font-bold text-slate-800">Field Service activities</h3>
        <div class="grid grid-cols-2 gap-3 md:grid-cols-3">
            @foreach([['Field jobs',$summary['field_total']],['Completed / verified',$summary['field_completed']],['Outstanding',$summary['field_outstanding']]] as [$label,$value])
            <div class="rounded-xl border bg-white p-4"><p class="text-xs font-semibold uppercase text-slate-500">{{ $label }}</p><p class="mt-1 text-2xl font-bold">{{ $value }}</p></div>
            @endforeach
        </div>
        <div class="mt-3 overflow-x-auto rounded-xl border bg-white"><table class="min-w-full text-sm"><thead class="bg-slate-50 text-left text-xs uppercase"><tr>@foreach(['Work order','Reported','Asset / site','Department','Technician','Type','Status','Work performed'] as $h)<th class="px-3 py-3">{{ $h }}</th>@endforeach</tr></thead><tbody class="divide-y">
        @forelse($orders as $w)<tr><td class="px-3 py-3 font-semibold">{{ $w->wo_number }}</td><td class="px-3 py-3">{{ optional($w->reported_at)->format('H:i') }}</td><td class="px-3 py-3">{{ $w->asset?->name ?? '—' }}</td><td class="px-3 py-3">{{ $w->asset?->department?->name ?? '—' }}</td><td class="px-3 py-3">{{ $w->assignee?->name ?? 'Unassigned' }}</td><td class="px-3 py-3">{{ ucfirst($w->type) }}</td><td class="px-3 py-3">{{ str_replace('_',' ',ucfirst($w->status)) }}</td><td class="px-3 py-3">{{ $w->work_performed ?: $w->problem }}</td></tr>
        @empty<tr><td colspan="8" class="px-4 py-6 text-center text-slate-500">No Field Service work orders reported or completed on this date for the selected filters.</td></tr>@endforelse
        </tbody></table></div>
    </section>
</div>
@endsection
