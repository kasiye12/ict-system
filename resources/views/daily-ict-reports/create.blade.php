@extends('layouts.app')
@section('title', 'Add Daily ICT Activity')
@section('header', 'Add Daily ICT Activity')

@section('content')
<div class="mx-auto max-w-4xl rounded-xl border bg-white shadow-sm">
    <form method="POST" action="{{ route('reports.daily.store') }}" class="space-y-6 p-6">
        @csrf
        @if($errors->any())<div class="rounded-lg bg-red-50 p-3 text-sm text-red-700">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
        <div class="grid gap-4 md:grid-cols-2">
            <div><label class="mb-1 block text-sm font-medium">Gregorian date *</label><input required type="date" name="report_date" value="{{ old('report_date', now()->toDateString()) }}" class="w-full rounded-lg border-slate-300"></div>
            <div><label class="mb-1 block text-sm font-medium">Ethiopian date</label><input name="ethiopian_date" value="{{ old('ethiopian_date') }}" placeholder="e.g. Tahsas 5, 2019 E.C." class="w-full rounded-lg border-slate-300"></div>
            <div><label class="mb-1 block text-sm font-medium">Site / Department *</label><input required name="site_department" value="{{ old('site_department','Head Office (Addis Ababa)') }}" class="w-full rounded-lg border-slate-300"></div>
            <div><label class="mb-1 block text-sm font-medium">Category *</label><select required name="category" class="w-full rounded-lg border-slate-300">@foreach(['Hardware & Peripherals','Printer & Copier','Network & Internet','Software & Applications','ERP Support','CCTV & Security','Field Repair / Maintenance','User Support','Other'] as $v)<option @selected(old('category')===$v)>{{ $v }}</option>@endforeach</select></div>
            <div class="md:col-span-2"><label class="mb-1 block text-sm font-medium">Task / Issue Title *</label><input required name="task_title" value="{{ old('task_title') }}" class="w-full rounded-lg border-slate-300"></div>
            <div class="md:col-span-2"><label class="mb-1 block text-sm font-medium">Work Description / Action Taken *</label><textarea required name="work_description" rows="4" class="w-full rounded-lg border-slate-300">{{ old('work_description') }}</textarea></div>
            <div><label class="mb-1 block text-sm font-medium">Status *</label><select name="status" class="w-full rounded-lg border-slate-300">@foreach(['Completed','In Progress','Pending','Escalated'] as $v)<option @selected(old('status','Completed')===$v)>{{ $v }}</option>@endforeach</select></div>
            <div><label class="mb-1 block text-sm font-medium">Priority *</label><select name="priority" class="w-full rounded-lg border-slate-300">@foreach(['Low','Medium','High','Urgent'] as $v)<option @selected(old('priority','Medium')===$v)>{{ $v }}</option>@endforeach</select></div>
            <div><label class="mb-1 block text-sm font-medium">Support hours *</label><input required type="number" min="0" max="24" step="0.01" name="hours" value="{{ old('hours','0.5') }}" class="w-full rounded-lg border-slate-300"></div>
            <div><label class="mb-1 block text-sm font-medium">IT Officer</label><select name="it_officer_id" class="w-full rounded-lg border-slate-300"><option value="">Use my account</option>@foreach($officers as $officer)<option value="{{ $officer->id }}" @selected(old('it_officer_id')==$officer->id)>{{ $officer->name }}</option>@endforeach</select></div>
            <div><label class="mb-1 block text-sm font-medium">Requested By</label><input name="requested_by" value="{{ old('requested_by') }}" class="w-full rounded-lg border-slate-300"></div>
            <div><label class="mb-1 block text-sm font-medium">Remarks</label><textarea name="remarks" rows="2" class="w-full rounded-lg border-slate-300">{{ old('remarks') }}</textarea></div>
        </div>
        <div class="flex justify-end gap-3 border-t pt-4"><a href="{{ route('reports.daily') }}" class="rounded-lg border px-4 py-2 text-sm">Cancel</a><button class="rounded-lg bg-blue-600 px-5 py-2 text-sm font-semibold text-white">Save daily activity</button></div>
    </form>
</div>
@endsection
