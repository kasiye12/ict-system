@extends('layouts.app')
@section('title', 'CCTV Management')
@section('header', 'CCTV Camera Management')

@section('content')
<div class="space-y-6 animate-fade-in">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Add Camera</h3>
        <form method="POST" action="{{ route('cctv.store') }}" class="grid grid-cols-1 md:grid-cols-6 gap-4 items-end">
            @csrf
            <div class="md:col-span-2">
                <label class="label-text">Linked Asset</label>
                <select name="asset_id" class="input-field">
                    @foreach(App\Models\Asset::orderBy('name')->get() as $a)
                        <option value="{{ $a->id }}">{{ $a->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-1"><label class="label-text">Camera Code</label><input name="camera_code" required class="input-field" placeholder="CAM-01"></div>
            <div class="md:col-span-1"><label class="label-text">Location</label><input name="location" required class="input-field" placeholder="Gate 1"></div>
            <div class="md:col-span-1">
                <label class="label-text">Status</label>
                <select name="status" class="input-field">
                    <option value="operational">Operational</option>
                    <option value="offline">Offline</option>
                    <option value="faulty">Faulty</option>
                    <option value="maintenance">Maintenance</option>
                </select>
            </div>
            <div class="md:col-span-1"><button class="btn-primary h-[46px]">Add</button></div>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Code</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Location</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Asset</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($cameras as $cam)
                <tr>
                    <td class="px-6 py-4 font-mono text-sm">{{ $cam->camera_code }}</td>
                    <td class="px-6 py-4 text-sm">{{ $cam->location }}</td>
                    <td class="px-6 py-4 text-sm">{{ $cam->asset->name }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-0.5 rounded text-xs font-medium {{ $cam->status === 'operational' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ ucfirst($cam->status) }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
