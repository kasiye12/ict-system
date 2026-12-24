@extends('layouts.app')
@section('title', 'Outsourced Maintenance & Costs')
@section('header', 'Outsourced Maintenance & Cost Management')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    @if(session('success'))<div class="rounded-lg bg-green-50 p-3 text-green-800">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="rounded-lg bg-red-50 p-3 text-red-800">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif

    <form method="GET" class="flex flex-wrap gap-3 items-end bg-white p-4 rounded-xl border">
        <div><label class="block text-xs text-gray-500">Fiscal year</label><input class="input-field" type="number" name="year" value="{{ $year }}"></div>
        <div><label class="block text-xs text-gray-500">Status</label><select class="input-field" name="status"><option value="">All statuses</option>@foreach(['requested','approved','in_progress','completed','rejected'] as $status)<option value="{{ $status }}" @selected(request('status')===$status)>{{ ucfirst(str_replace('_',' ',$status)) }}</option>@endforeach</select></div>
        <button class="btn-primary">Filter</button>
        <a href="{{ route('outsourced-maintenance.index') }}" class="text-sm text-gray-600">Reset</a>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-5 gap-3">
        @foreach(['records'=>'Requests','approved'=>'Approved Budget','actual'=>'Actual Cost','paid'=>'Paid','outstanding'=>'Outstanding'] as $key=>$label)
        <div class="bg-white rounded-xl border p-4"><div class="text-xs uppercase text-gray-500">{{ $label }}</div><div class="text-xl font-bold mt-2">{{ $key==='records' ? number_format($summary[$key]) : number_format($summary[$key],2) }}</div></div>
        @endforeach
    </div>

    <details class="bg-white border rounded-xl p-5">
        <summary class="font-semibold cursor-pointer">Register outsourced maintenance</summary>
        <form method="POST" action="{{ route('outsourced-maintenance.store') }}" class="grid grid-cols-1 md:grid-cols-3 gap-3 mt-4">
            @csrf
            <div><label class="text-xs text-gray-600">Asset</label><select required name="asset_id" class="input-field w-full"><option value="">Select asset</option>@foreach(\App\Models\Asset::orderBy('name')->get() as $asset)<option value="{{ $asset->id }}">{{ $asset->asset_code }} — {{ $asset->name }}</option>@endforeach</select></div>
            <div><label class="text-xs text-gray-600">Service provider / vendor</label><input required name="vendor_name" class="input-field w-full"></div>
            <div><label class="text-xs text-gray-600">Vendor contact</label><input name="vendor_contact" class="input-field w-full"></div>
            <div><label class="text-xs text-gray-600">Contract / PO reference</label><input name="contract_reference" class="input-field w-full"></div>
            <div><label class="text-xs text-gray-600">Request date</label><input required type="date" name="requested_at" value="{{ now()->toDateString() }}" class="input-field w-full"></div>
            <div><label class="text-xs text-gray-600">Quotation amount</label><input type="number" min="0" step="0.01" name="quotation_amount" class="input-field w-full"></div>
            <div><label class="text-xs text-gray-600">Approved amount</label><input type="number" min="0" step="0.01" name="approved_amount" class="input-field w-full"></div>
            <div><label class="text-xs text-gray-600">Scheduled start</label><input type="date" name="scheduled_start" class="input-field w-full"></div>
            <div><label class="text-xs text-gray-600">Scheduled end</label><input type="date" name="scheduled_end" class="input-field w-full"></div>
            <div class="md:col-span-3"><label class="text-xs text-gray-600">Work scope / reason</label><textarea required name="work_scope" rows="2" class="input-field w-full"></textarea></div>
            <div class="md:col-span-3"><label class="text-xs text-gray-600">Notes</label><textarea name="notes" rows="2" class="input-field w-full"></textarea></div>
            <div class="md:col-span-3"><button class="btn-primary">Save request</button></div>
        </form>
    </details>

    <div class="bg-white border rounded-xl overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-xs uppercase text-gray-500"><tr>
                <th class="p-3 text-left">Asset / Provider</th><th class="p-3 text-left">Scope</th><th class="p-3 text-left">Status</th><th class="p-3 text-right">Approved</th><th class="p-3 text-right">Actual</th><th class="p-3 text-right">Paid</th><th class="p-3 text-right">Balance</th><th class="p-3 text-center">Action</th>
            </tr></thead>
            <tbody class="divide-y">
            @forelse($records as $record)
                <tr class="align-top">
                    <td class="p-3"><strong>{{ $record->asset->asset_code }} — {{ $record->asset->name }}</strong><div class="text-gray-500">{{ $record->vendor_name }}</div><div class="text-xs text-gray-400">{{ $record->contract_reference }}</div></td>
                    <td class="p-3 max-w-xs">{{ $record->work_scope }}<div class="text-xs text-gray-400">{{ optional($record->requested_at)->format('d M Y') }}</div></td>
                    <td class="p-3">{{ ucfirst(str_replace('_',' ',$record->status)) }}<div class="text-xs text-gray-500">{{ ucfirst($record->payment_status) }}</div></td>
                    <td class="p-3 text-right">{{ number_format($record->approved_amount,2) }}</td>
                    <td class="p-3 text-right">{{ number_format($record->actual_cost,2) }}</td>
                    <td class="p-3 text-right">{{ number_format($record->paid_amount,2) }}</td>
                    <td class="p-3 text-right font-semibold">{{ number_format($record->balanceDue(),2) }}</td>
                    <td class="p-3 text-center">
                        <span class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">#{{ $record->id }}</span>
                    </td>
                </tr>
                <tr class="bg-slate-50/70">
                    <td colspan="8" class="px-4 pb-4 pt-2">
                        <details class="group rounded-xl border border-slate-200 bg-white shadow-sm">
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-3 px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                                <span class="flex items-center gap-2"><span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">✎</span>Manage request #{{ $record->id }} — update status and financial details</span>
                                <span class="text-xs font-medium text-indigo-600 group-open:hidden">Open editor ↓</span>
                                <span class="hidden text-xs font-medium text-indigo-600 group-open:inline">Close editor ↑</span>
                            </summary>
                            <form method="POST" action="{{ route('outsourced-maintenance.update',$record) }}" class="grid grid-cols-1 gap-4 border-t border-slate-100 p-4 sm:grid-cols-2 xl:grid-cols-4">
                                @csrf @method('PUT')
                                <div>
                                    <label class="mb-1 block text-xs font-semibold text-slate-600">Maintenance status</label>
                                    <select name="status" class="input-field w-full">@foreach(['requested','approved','in_progress','completed','rejected'] as $status)<option value="{{ $status }}" @selected($record->status===$status)>{{ ucfirst(str_replace('_',' ',$status)) }}</option>@endforeach</select>
                                </div>
                                <div>
                                    <label class="mb-1 block text-xs font-semibold text-slate-600">Approved amount</label>
                                    <input name="approved_amount" type="number" min="0" step="0.01" value="{{ $record->approved_amount }}" placeholder="0.00" class="input-field w-full">
                                </div>
                                <div>
                                    <label class="mb-1 block text-xs font-semibold text-slate-600">Actual cost</label>
                                    <input name="actual_cost" type="number" min="0" step="0.01" value="{{ $record->actual_cost }}" placeholder="0.00" class="input-field w-full">
                                </div>
                                <div>
                                    <label class="mb-1 block text-xs font-semibold text-slate-600">Paid amount</label>
                                    <input name="paid_amount" type="number" min="0" step="0.01" value="{{ $record->paid_amount }}" placeholder="0.00" class="input-field w-full">
                                </div>
                                <div>
                                    <label class="mb-1 block text-xs font-semibold text-slate-600">Invoice number</label>
                                    <input name="invoice_number" value="{{ $record->invoice_number }}" placeholder="Invoice number" class="input-field w-full">
                                </div>
                                <div>
                                    <label class="mb-1 block text-xs font-semibold text-slate-600">Payment status</label>
                                    <select name="payment_status" class="input-field w-full">@foreach(['unpaid','partial','paid'] as $payment)<option value="{{ $payment }}" @selected($record->payment_status===$payment)>{{ ucfirst($payment) }}</option>@endforeach</select>
                                </div>
                                <div class="sm:col-span-2 xl:col-span-2">
                                    <label class="mb-1 block text-xs font-semibold text-slate-600">Notes</label>
                                    <textarea name="notes" rows="2" class="input-field w-full" placeholder="Add invoice, payment or maintenance notes">{{ $record->notes }}</textarea>
                                </div>
                                <div class="flex items-end">
                                    <button class="btn-primary w-full">Save changes</button>
                                </div>
                            </form>
                        </details>
                    </td>
                </tr>
            @empty<tr><td colspan="8" class="p-8 text-center text-gray-500">No outsourced maintenance records found.</td></tr>@endforelse
            </tbody>
        </table>
        <div class="p-4">{{ $records->links() }}</div>
    </div>
    <p class="text-xs text-gray-500">Amounts use the application's configured currency. Record approved amounts, actual invoices and payments separately for audit and outstanding-balance tracking.</p>
</div>
@endsection
