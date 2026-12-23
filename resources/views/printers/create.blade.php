@extends('layouts.app')
@section('title', 'Register Printer')
@section('header', 'Register Printer')

@section('content')
<div class="max-w-2xl mx-auto animate-fade-in">
    <form method="POST" action="{{ route('printers.store') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        @csrf
        <div class="p-6 sm:p-8 space-y-6">
            <div>
                <label class="label-text">Link to ICT Asset <span class="text-red-500">*</span></label>
                <select name="asset_id" required class="input-field">
                    <option value="">Select an existing asset...</option>
                    @foreach($assets as $a)
                        <option value="{{ $a->id }}">{{ $a->asset_code }} - {{ $a->name }}</option>
                    @endforeach
                </select>
                <p class="mt-1 text-xs text-gray-500">The printer must first exist in the Asset register.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div><label class="label-text">Device Type <span class="text-red-500">*</span></label>
                    <select name="device_type" required class="input-field">
                        <option value="printer">Printer</option>
                        <option value="copier">Copy Machine (Photocopier)</option>
                        <option value="scanner">Scanner</option>
                        <option value="multifunction">Multifunction (Print/Copy/Scan)</option>
                    </select>
                </div>
                <div><label class="label-text">Brand <span class="text-red-500">*</span></label><input name="brand" required class="input-field"></div>
                <div><label class="label-text">Model <span class="text-red-500">*</span></label><input name="model" required class="input-field"></div>
                <div><label class="label-text">Serial No</label><input name="serial_no" class="input-field"></div>
                <div><label class="label-text">Location</label><input name="location" class="input-field" placeholder="e.g. Finance Office"></div>
                <div class="md:col-span-2">
                    <label class="label-text">Compatible Toners (comma separated)</label>
                    <input name="compatible_toners" class="input-field" placeholder="e.g. HP 85A, HP 05A">
                </div>
            </div>
        </div>
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
            <a href="{{ route('printers.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</a>
            <button type="submit" class="px-6 py-2 text-sm font-medium text-white bg-brand-600 rounded-lg hover:bg-brand-700">Save Printer</button>
        </div>
    </form>
</div>
@endsection
