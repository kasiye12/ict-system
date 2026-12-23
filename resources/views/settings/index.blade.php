@extends('layouts.app')
@section('title', 'System Settings')
@section('header', 'System Configuration')

@section('content')
<div class="max-w-6xl mx-auto space-y-6 animate-fade-in">
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- Left Sidebar: System Info -->
        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-3 mb-4">System Health</h3>
                <div class="space-y-4 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Database Size</span>
                        <span class="font-bold text-brand-600">{{ $dbSizeMB }} MB</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">PHP Version</span>
                        <span class="font-medium">{{ $phpVersion }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Laravel Version</span>
                        <span class="font-medium">{{ $laravelVersion }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="text-lg font-bold text-gray-900 border-b border-gray-100 pb-3 mb-4">Database Backup</h3>
                <form method="POST" action="{{ route('settings.backup') }}">
                    @csrf
                    <button type="submit" class="btn-primary flex items-center gap-2 w-full justify-center">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        Download Backup
                    </button>
                </form>
                <a href="{{ route('settings.backups') }}" class="block text-center text-sm text-brand-600 hover:underline mt-4">View Backup History</a>
            </div>
        </div>

        <!-- Right Area: Settings Form -->
        <div class="md:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50">
                    <h3 class="text-lg font-semibold text-gray-900">Company Information</h3>
                    <p class="text-sm text-gray-500">This information appears on all PDF reports and invoices.</p>
                </div>
                
                <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data" class="p-6 space-y-6">
                    @csrf
                    
                    <!-- Current Logo Display -->
                    <div class="flex items-center gap-4 border-b border-gray-100 pb-6 mb-4">
                        <div class="h-20 w-20 bg-gray-50 border border-gray-200 rounded-lg flex items-center justify-center p-2">
                            <img src="{{ asset($settings['company_logo']) }}" alt="Logo" class="max-h-full max-w-full">
                        </div>
                        <div class="flex-1">
                            <label class="label-text">Company Logo</label>
                            <input type="file" name="company_logo" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100">
                            <p class="text-xs text-gray-500 mt-1">Upload a JPG or PNG. Max size: 2MB. This logo appears on all PDF exports.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="label-text">Company Name <span class="text-red-500">*</span></label>
                            <input name="company_name" value="{{ $settings['company_name'] }}" required class="input-field">
                        </div>
                        
                        <div>
                            <label class="label-text">Official Email <span class="text-red-500">*</span></label>
                            <input type="email" name="company_email" value="{{ $settings['company_email'] }}" required class="input-field">
                        </div>
                        <div>
                            <label class="label-text">Phone Number <span class="text-red-500">*</span></label>
                            <input name="company_phone" value="{{ $settings['company_phone'] }}" required class="input-field">
                        </div>

                        <div class="md:col-span-2">
                            <label class="label-text">Head Office Address <span class="text-red-500">*</span></label>
                            <input name="company_address" value="{{ $settings['company_address'] }}" required class="input-field">
                        </div>

                        <div>
                            <label class="label-text">Default Currency <span class="text-red-500">*</span></label>
                            <select name="currency" class="input-field">
                                <option value="ETB" @selected($settings['currency'] === 'ETB')>ETB (Ethiopian Birr)</option>
                                <option value="USD" @selected($settings['currency'] === 'USD')>USD (US Dollar)</option>
                                <option value="EUR" @selected($settings['currency'] === 'EUR')>EUR (Euro)</option>
                            </select>
                        </div>
                        <div>
                            <label class="label-text">Fiscal Year <span class="text-red-500">*</span></label>
                            <input type="number" name="fiscal_year" value="{{ $settings['fiscal_year'] }}" required class="input-field">
                        </div>
                    </div>

                    <div class="flex justify-end pt-4 border-t border-gray-100">
                        <button type="submit" class="btn-primary w-auto px-8 py-2">Save Configuration</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
