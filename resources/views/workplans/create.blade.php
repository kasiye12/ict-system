@extends('layouts.app')

@section('title', 'New Work Plan')
@section('header', 'Create Work Plan')

@section('content')
<div class="max-w-2xl mx-auto animate-fade-in">
    <form method="POST" action="{{ route('workplans.store') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        @csrf
        
        <div class="p-6 sm:p-8 space-y-6">
            <div>
                <label class="label-text">Reporting Period <span class="text-red-500">*</span></label>
                <select name="period_type" required class="input-field">
                    <option value="weekly">Weekly Plan</option>
                    <option value="monthly">Monthly Plan</option>
                    <option value="quarterly">Quarterly Plan</option>
                    <option value="yearly">Yearly Plan</option>
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="label-text">Start Date <span class="text-red-500">*</span></label>
                    <input type="date" name="period_start" required class="input-field">
                </div>
                <div>
                    <label class="label-text">End Date <span class="text-red-500">*</span></label>
                    <input type="date" name="period_end" required class="input-field">
                </div>
            </div>
        </div>

        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
            <a href="{{ route('workplans.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</a>
            <button type="submit" class="px-6 py-2 text-sm font-medium text-white bg-brand-600 rounded-lg hover:bg-brand-700 focus:ring-4 focus:ring-brand-500/20">Create Plan</button>
        </div>
    </form>
</div>
@endsection
