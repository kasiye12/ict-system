@extends('layouts.app')
@section('title', 'Daily ICT Report')
@section('header', 'Daily ICT Support & Operations Report')
@section('content')
<div class="mx-auto max-w-7xl space-y-5 bg-white p-6 print:p-0">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div><h1 class="text-2xl font-bold">TNT CONSTRUCTION & TRADING PLC</h1><p class="text-sm text-slate-500">ICT Support & Infrastructure Department · Daily Report</p><p class="mt-2 font-semibold">Report date: {{ \Carbon\Carbon::parse($date)->format('d F Y') }}</p></div>
        <div class="flex gap-2 print:hidden"><button onclick="window.print()" class="rounded-lg border px-4 py-2 text-sm">Print / Save PDF</button><a href="{{ route('reports.daily.export',$date) }}" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm text-white">Export CSV</a></div>
    </div>
    <div class="grid grid-cols-2 gap-3 md:grid-cols-5">
        @foreach([['Total Tasks',$summary['total']],['Completed',$summary['completed']],['In Progress',$summary['in_progress']],['Pending / Escalated',$summary['pending']],['Support Hours',number_format($summary['hours'],2)]] as [$label,$value])
            <div class="rounded-lg border p-3"><p class="text-xs uppercase text-slate-500">{{ $label }}</p><p class="mt-1 text-xl font-bold">{{ $value }}</p></div>
        @endforeach
    </div>
    <div class="overflow-x-auto"><table class="min-w-full border-collapse text-sm">
        <thead><tr class="bg-slate-100">@foreach(['No.','Ethiopian Date','Site / Department','Category','Task / Issue Title','Work Description / Action Taken','Status','Priority','Hours','IT Officer','Requested By','Remarks'] as $h)<th class="border p-2 text-left text-xs">{{ $h }}</th>@endforeach</tr></thead>
        <tbody>@foreach($logs as $i=>$log)<tr>@foreach([$i+1,$log->ethiopian_date,$log->site_department,$log->category,$log->task_title,$log->work_description,$log->status,$log->priority,number_format((float)$log->hours,2),$log->it_officer_name,$log->requested_by,$log->remarks] as $v)<td class="border p-2 align-top">{{ $v }}</td>@endforeach</tr>@endforeach</tbody>
        <tfoot><tr class="bg-slate-50 font-bold"><td class="border p-2" colspan="8">TOTAL</td><td class="border p-2">{{ number_format($summary['hours'],2) }}</td><td class="border p-2" colspan="3">{{ $summary['total'] }} logged tasks</td></tr></tfoot>
    </table></div>
    <div class="grid gap-8 pt-10 md:grid-cols-3"><div class="border-t pt-2 text-sm">Prepared By: ICT Officer</div><div class="border-t pt-2 text-sm">Checked By: ICT Department Head</div><div class="border-t pt-2 text-sm">Approved By: Operations / General Manager</div></div>
</div>
<style>@media print { nav, aside, header, .print\:hidden { display:none !important } body { background:white !important } }</style>
@endsection
