@extends('layouts.app')
@section('title', 'Submit Ticket')
@section('header', 'Submit ICT Support Request')

@section('content')
<div class="max-w-4xl mx-auto animate-fade-in">
    
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6 flex gap-3">
        <svg class="h-5 w-5 text-blue-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <div class="text-sm text-blue-800">
            <strong>Important:</strong> Your department is automatically assigned from your employee profile. Select your project site and describe the issue so the ICT team can dispatch the right technician.
        </div>
    </div>

    <form method="POST" action="{{ route('tickets.store') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        @csrf
        
        <div class="p-6 sm:p-8 space-y-6">
            
            @if($errors->any())
                <div class="p-4 bg-red-50 text-red-700 rounded-lg text-sm border border-red-200">
                    <ul class="list-disc list-inside font-medium">
                        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <!-- Employee details are taken from the authenticated account. No quantity field is part of a service request. -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 rounded-xl border border-slate-200 bg-slate-50 p-4">
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Requesting Employee</div>
                    <div class="mt-1 font-semibold text-slate-800">{{ auth()->user()->name }}</div>
                    <div class="text-xs text-slate-500">{{ auth()->user()->email }}</div>
                </div>
                <div>
                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">Employee Department</div>
                    <div class="mt-1 font-semibold text-slate-800">{{ auth()->user()->department?->name ?? 'Not assigned' }}</div>
                    <div class="text-xs text-emerald-700">Automatically loaded from your employee profile</div>
                </div>
            </div>

            <!-- Mandatory Fields -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="label-text">Your Department <span class="text-red-500">*</span></label>
                    @if($canChooseDepartment)
                        <select name="department_id" required class="input-field">
                            <option value="">Select Department...</option>
                            @foreach($departments as $d)
                                <option value="{{ $d->id }}" @selected(old('department_id', $selectedDepartment)==$d->id)>{{ $d->name }}</option>
                            @endforeach
                        </select>
                    @else
                        <div class="input-field flex min-h-11 items-center justify-between bg-slate-50 text-slate-700" aria-readonly="true">
                            <span>{{ auth()->user()->department?->name ?? 'Department not assigned' }}</span>
                            <span class="text-xs font-semibold text-emerald-700">Automatically assigned</span>
                        </div>
                        <input type="hidden" name="department_id" value="{{ $selectedDepartment }}">
                        <p class="mt-1 text-xs text-slate-500">Your department is taken from your employee profile and cannot be changed here.</p>
                    @endif
                </div>
                <div>
                    <label class="label-text">Project Site / Location <span class="text-red-500">*</span></label>
                    <select name="location_id" required class="input-field">
                        <option value="">Select Site...</option>
                        @foreach($locations as $l)
                            <option value="{{ $l->id }}" @selected(old('location_id')==$l->id)>{{ $l->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label-text">Issue Category <span class="text-red-500">*</span></label>
                    <select name="ticket_category_id" required class="input-field">
                        <option value="">Select Category...</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" @selected(old('ticket_category_id')==$c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Priority & Impact -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="label-text">Priority Level <span class="text-red-500">*</span></label>
                    <select name="priority" required class="input-field">
                        @foreach(['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'urgent' => 'Urgent'] as $val => $label)
                            <option value="{{ $val }}" @selected(old('priority')===$val)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label-text">Impact on Operations <span class="text-red-500">*</span></label>
                    <select name="impact" required class="input-field">
                        @foreach(['low' => 'Low - Just me', 'medium' => 'Medium - My team', 'high' => 'High - Entire department', 'critical' => 'Critical - Company-wide'] as $val => $label)
                            <option value="{{ $val }}" @selected(old('impact')===$val)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Detailed Error Field -->
            <div class="bg-gray-50 rounded-xl p-4 border border-gray-200 mt-6">
                <label class="label-text text-lg">Detailed Error / Issue Description <span class="text-red-500">*</span></label>
                <p class="text-xs text-gray-500 mb-3">Please provide the exact error message, what you were doing when it happened, and any troubleshooting you've already tried.</p>
                <textarea name="description" rows="6" required class="input-field" placeholder="Example: When I open the Finance ERP module on my laptop, it shows an error 'Connection Timeout'. I tried restarting my computer and connecting to a different Wi-Fi network, but the error persists. I need this fixed urgently to submit the monthly payroll.">{{ old('description') }}</textarea>
                <div class="mt-2 text-xs text-gray-400">Minimum 15 characters required.</div>
            </div>
            
        </div>

        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
            <a href="{{ route('tickets.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</a>
            <button type="submit" class="px-6 py-2 text-sm font-medium text-white bg-brand-600 rounded-lg hover:bg-brand-700">Submit Ticket</button>
        </div>
    </form>
</div>
@endsection