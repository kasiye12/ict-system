@extends('layouts.app')
@section('title', 'Master Data')
@section('header', 'Master Data Management')

@section('content')
<div class="max-w-6xl mx-auto space-y-6 animate-fade-in" x-data="{ tab: 'branches' }">
    
    <!-- Tabs -->
    <div class="flex flex-wrap gap-2 border-b border-gray-200 pb-2">
        @php
            $tabs = ['branches'=>'Branches','locations'=>'Locations','projects'=>'Project Sites','departments'=>'Departments','assets'=>'Asset Categories','inventory'=>'Inventory Categories','tickets'=>'Ticket Categories','activities'=>'Activity Categories'];
        @endphp
        @foreach($tabs as $key => $label)
        <button @click="tab = '{{ $key }}'" :class="tab === '{{ $key }}' ? 'bg-brand-50 text-brand-700 border-brand-500' : 'text-gray-500 border-transparent hover:text-gray-700 hover:border-gray-300'" class="px-4 py-2 text-sm font-medium border-b-2 rounded-t-lg transition">{{ $label }}</button>
        @endforeach
    </div>

    <!-- BRANCHES TAB -->
    <div x-show="tab === 'branches'" class="grid md:grid-cols-3 gap-6">
        <div class="md:col-span-1 bg-white rounded-xl shadow-sm border border-gray-100 p-6 h-fit">
            <h3 class="font-semibold text-gray-900 mb-4">Add Branch</h3>
            <form method="POST" action="{{ route('master.branch') }}" class="space-y-4">
                @csrf
                <div><label class="label-text">Name</label><input name="name" required class="input-field"></div>
                <div><label class="label-text">Code</label><input name="code" required class="input-field"></div>
                <button class="btn-primary">Save</button>
            </form>
        </div>
        <div class="md:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50"><tr><th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Name</th><th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Code</th><th class="px-4 py-3 text-right text-xs font-semibold text-gray-500">Actions</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($branches as $b)
                    <tr x-data="{ editing: false }">
                        <template x-if="!editing">
                            <td class="px-4 py-3 text-sm font-medium">{{ $b->name }}</td>
                        </template>
                        <template x-if="editing">
                            <td colspan="2" class="px-4 py-3">
                                <form method="POST" action="{{ route('master.branch.update', $b) }}" class="flex gap-2">
                                    @csrf @method('PUT')
                                    <input name="name" value="{{ $b->name }}" required class="input-field text-sm py-1">
                                    <input name="code" value="{{ $b->code }}" required class="input-field text-sm py-1 w-24">
                                    <button type="submit" class="text-green-600 text-sm font-bold">Save</button>
                                </form>
                            </td>
                        </template>
                        <template x-if="!editing">
                            <td class="px-4 py-3 text-sm text-gray-500">{{ $b->code }}</td>
                        </template>
                        <td class="px-4 py-3 text-right">
                            <template x-if="!editing">
                                <div class="flex gap-2 justify-end">
                                    <button @click="editing = true" class="text-brand-600 text-sm">Edit</button>
                                    <form method="POST" action="{{ route('master.branch.destroy', $b) }}" onsubmit="return confirm('Delete?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 text-sm">Delete</button>
                                    </form>
                                </div>
                            </template>
                            <template x-if="editing">
                                <button @click="editing = false" class="text-gray-500 text-sm">Cancel</button>
                            </template>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- LOCATIONS TAB -->
    <div x-show="tab === 'locations'" class="grid md:grid-cols-3 gap-6" style="display:none;">
        <div class="md:col-span-1 bg-white rounded-xl shadow-sm border border-gray-100 p-6 h-fit">
            <h3 class="font-semibold text-gray-900 mb-4">Add Location</h3>
            <form method="POST" action="{{ route('master.location') }}" class="space-y-4">
                @csrf
                <div><label class="label-text">Branch</label>
                    <select name="branch_id" required class="input-field">
                        @foreach($branches as $b)<option value="{{ $b->id }}">{{ $b->name }}</option>@endforeach
                    </select>
                </div>
                <div><label class="label-text">Name</label><input name="name" required class="input-field"></div>
                <button class="btn-primary">Save</button>
            </form>
        </div>
        <div class="md:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50"><tr><th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Name</th><th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Branch</th><th class="px-4 py-3 text-right text-xs font-semibold text-gray-500">Actions</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($locations as $loc)
                    <tr x-data="{ editing: false }">
                        <template x-if="!editing"><td class="px-4 py-3 text-sm font-medium">{{ $loc->name }}</td></template>
                        <template x-if="editing">
                            <td colspan="2" class="px-4 py-3">
                                <form method="POST" action="{{ route('master.location.update', $loc) }}" class="flex gap-2">
                                    @csrf @method('PUT')
                                    <select name="branch_id" class="input-field text-sm py-1">
                                        @foreach($branches as $b)<option value="{{ $b->id }}" @selected($loc->branch_id == $b->id)>{{ $b->name }}</option>@endforeach
                                    </select>
                                    <input name="name" value="{{ $loc->name }}" required class="input-field text-sm py-1">
                                    <button type="submit" class="text-green-600 text-sm font-bold">Save</button>
                                </form>
                            </td>
                        </template>
                        <template x-if="!editing"><td class="px-4 py-3 text-sm text-gray-500">{{ $loc->branch->name ?? '-' }}</td></template>
                        <td class="px-4 py-3 text-right">
                            <template x-if="!editing">
                                <div class="flex gap-2 justify-end">
                                    <button @click="editing = true" class="text-brand-600 text-sm">Edit</button>
                                    <form method="POST" action="{{ route('master.location.destroy', $loc) }}" onsubmit="return confirm('Delete?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 text-sm">Delete</button>
                                    </form>
                                </div>
                            </template>
                            <template x-if="editing"><button @click="editing = false" class="text-gray-500 text-sm">Cancel</button></template>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- PROJECTS TAB -->
    <div x-show="tab === 'projects'" class="grid md:grid-cols-3 gap-6" style="display:none;">
        <div class="md:col-span-1 bg-white rounded-xl shadow-sm border border-gray-100 p-6 h-fit">
            <h3 class="font-semibold text-gray-900 mb-4">Add Project Site</h3>
            <form method="POST" action="{{ route('master.project') }}" class="space-y-4">
                @csrf
                <div><label class="label-text">Name</label><input name="name" required class="input-field"></div>
                <div><label class="label-text">Code</label><input name="code" required class="input-field"></div>
                <div><label class="label-text">Address</label><input name="site_location" class="input-field"></div>
                <button class="btn-primary">Save</button>
            </form>
        </div>
        <div class="md:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50"><tr><th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Project</th><th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Code</th><th class="px-4 py-3 text-right text-xs font-semibold text-gray-500">Actions</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($projects as $p)
                    <tr x-data="{ editing: false }">
                        <template x-if="!editing">
                            <td class="px-4 py-3 text-sm font-medium">{{ $p->name }}<div class="text-xs text-gray-400">{{ $p->site_location }}</div></td>
                        </template>
                        <template x-if="editing">
                            <td colspan="2" class="px-4 py-3">
                                <form method="POST" action="{{ route('master.project.update', $p) }}" class="flex gap-2">
                                    @csrf @method('PUT')
                                    <input name="name" value="{{ $p->name }}" required class="input-field text-sm py-1">
                                    <input name="code" value="{{ $p->code }}" required class="input-field text-sm py-1 w-24">
                                    <input name="site_location" value="{{ $p->site_location }}" class="input-field text-sm py-1">
                                    <button type="submit" class="text-green-600 text-sm font-bold">Save</button>
                                </form>
                            </td>
                        </template>
                        <template x-if="!editing"><td class="px-4 py-3 text-sm text-gray-500">{{ $p->code }}</td></template>
                        <td class="px-4 py-3 text-right">
                            <template x-if="!editing">
                                <div class="flex gap-2 justify-end">
                                    <button @click="editing = true" class="text-brand-600 text-sm">Edit</button>
                                    <form method="POST" action="{{ route('master.project.destroy', $p) }}" onsubmit="return confirm('Delete?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 text-sm">Delete</button>
                                    </form>
                                </div>
                            </template>
                            <template x-if="editing"><button @click="editing = false" class="text-gray-500 text-sm">Cancel</button></template>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- DEPARTMENTS TAB -->
    <div x-show="tab === 'departments'" class="grid md:grid-cols-3 gap-6" style="display:none;">
        <div class="md:col-span-1 bg-white rounded-xl shadow-sm border border-gray-100 p-6 h-fit">
            <h3 class="font-semibold text-gray-900 mb-4">Add Department</h3>
            <form method="POST" action="{{ route('master.department') }}" class="space-y-4">
                @csrf
                <div><label class="label-text">Name</label><input name="name" required class="input-field"></div>
                <div><label class="label-text">Code</label><input name="code" required class="input-field"></div>
                <button class="btn-primary">Save</button>
            </form>
        </div>
        <div class="md:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50"><tr><th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Name</th><th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Code</th><th class="px-4 py-3 text-right text-xs font-semibold text-gray-500">Actions</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($departments as $d)
                    <tr x-data="{ editing: false }">
                        <template x-if="!editing"><td class="px-4 py-3 text-sm font-medium">{{ $d->name }}</td></template>
                        <template x-if="editing">
                            <td colspan="2" class="px-4 py-3">
                                <form method="POST" action="{{ route('master.department.update', $d) }}" class="flex gap-2">
                                    @csrf @method('PUT')
                                    <input name="name" value="{{ $d->name }}" required class="input-field text-sm py-1">
                                    <input name="code" value="{{ $d->code }}" required class="input-field text-sm py-1 w-24">
                                    <button type="submit" class="text-green-600 text-sm font-bold">Save</button>
                                </form>
                            </td>
                        </template>
                        <template x-if="!editing"><td class="px-4 py-3 text-sm text-gray-500">{{ $d->code }}</td></template>
                        <td class="px-4 py-3 text-right">
                            <template x-if="!editing">
                                <div class="flex gap-2 justify-end">
                                    <button @click="editing = true" class="text-brand-600 text-sm">Edit</button>
                                    <form method="POST" action="{{ route('master.department.destroy', $d) }}" onsubmit="return confirm('Delete?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 text-sm">Delete</button>
                                    </form>
                                </div>
                            </template>
                            <template x-if="editing"><button @click="editing = false" class="text-gray-500 text-sm">Cancel</button></template>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- ASSET CATEGORIES -->
    <div x-show="tab === 'assets'" class="grid md:grid-cols-3 gap-6" style="display:none;">
        <div class="md:col-span-1 bg-white rounded-xl shadow-sm border border-gray-100 p-6 h-fit">
            <h3 class="font-semibold text-gray-900 mb-4">Add Asset Category</h3>
            <form method="POST" action="{{ route('master.asset-category') }}" class="space-y-4">
                @csrf
                <div><label class="label-text">Name</label><input name="name" required class="input-field"></div>
                <div><label class="label-text">Code</label><input name="code" required class="input-field"></div>
                <button class="btn-primary">Save</button>
            </form>
        </div>
        <div class="md:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50"><tr><th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Name</th><th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Code</th><th class="px-4 py-3 text-right text-xs font-semibold text-gray-500">Actions</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($assetCategories as $ac)
                    <tr x-data="{ editing: false }">
                        <template x-if="!editing"><td class="px-4 py-3 text-sm font-medium">{{ $ac->name }}</td></template>
                        <template x-if="editing">
                            <td colspan="2" class="px-4 py-3">
                                <form method="POST" action="{{ route('master.asset-category.update', $ac) }}" class="flex gap-2">
                                    @csrf @method('PUT')
                                    <input name="name" value="{{ $ac->name }}" required class="input-field text-sm py-1">
                                    <input name="code" value="{{ $ac->code }}" required class="input-field text-sm py-1 w-24">
                                    <button type="submit" class="text-green-600 text-sm font-bold">Save</button>
                                </form>
                            </td>
                        </template>
                        <template x-if="!editing"><td class="px-4 py-3 text-sm text-gray-500">{{ $ac->code }}</td></template>
                        <td class="px-4 py-3 text-right">
                            <template x-if="!editing">
                                <div class="flex gap-2 justify-end">
                                    <button @click="editing = true" class="text-brand-600 text-sm">Edit</button>
                                    <form method="POST" action="{{ route('master.asset-category.destroy', $ac) }}" onsubmit="return confirm('Delete?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 text-sm">Delete</button>
                                    </form>
                                </div>
                            </template>
                            <template x-if="editing"><button @click="editing = false" class="text-gray-500 text-sm">Cancel</button></template>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- INVENTORY CATEGORIES -->
    <div x-show="tab === 'inventory'" class="grid md:grid-cols-3 gap-6" style="display:none;">
        <div class="md:col-span-1 bg-white rounded-xl shadow-sm border border-gray-100 p-6 h-fit">
            <h3 class="font-semibold text-gray-900 mb-4">Add Inventory Category</h3>
            <form method="POST" action="{{ route('master.inventory-category') }}" class="space-y-4">
                @csrf
                <div><label class="label-text">Name</label><input name="name" required class="input-field"></div>
                <button class="btn-primary">Save</button>
            </form>
        </div>
        <div class="md:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50"><tr><th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Name</th><th class="px-4 py-3 text-right text-xs font-semibold text-gray-500">Actions</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($inventoryCategories as $ic)
                    <tr x-data="{ editing: false }">
                        <template x-if="!editing"><td class="px-4 py-3 text-sm font-medium">{{ $ic->name }}</td></template>
                        <template x-if="editing">
                            <td colspan="1" class="px-4 py-3">
                                <form method="POST" action="{{ route('master.inventory-category.update', $ic) }}" class="flex gap-2">
                                    @csrf @method('PUT')
                                    <input name="name" value="{{ $ic->name }}" required class="input-field text-sm py-1">
                                    <button type="submit" class="text-green-600 text-sm font-bold">Save</button>
                                </form>
                            </td>
                        </template>
                        <td class="px-4 py-3 text-right">
                            <template x-if="!editing">
                                <div class="flex gap-2 justify-end">
                                    <button @click="editing = true" class="text-brand-600 text-sm">Edit</button>
                                    <form method="POST" action="{{ route('master.inventory-category.destroy', $ic) }}" onsubmit="return confirm('Delete?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 text-sm">Delete</button>
                                    </form>
                                </div>
                            </template>
                            <template x-if="editing"><button @click="editing = false" class="text-gray-500 text-sm">Cancel</button></template>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- TICKET CATEGORIES -->
    <div x-show="tab === 'tickets'" class="grid md:grid-cols-3 gap-6" style="display:none;">
        <div class="md:col-span-1 bg-white rounded-xl shadow-sm border border-gray-100 p-6 h-fit">
            <h3 class="font-semibold text-gray-900 mb-4">Add Ticket Category</h3>
            <form method="POST" action="{{ route('master.ticket-category') }}" class="space-y-4">
                @csrf
                <div><label class="label-text">Name</label><input name="name" required class="input-field"></div>
                <button class="btn-primary">Save</button>
            </form>
        </div>
        <div class="md:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50"><tr><th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Name</th><th class="px-4 py-3 text-right text-xs font-semibold text-gray-500">Actions</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($ticketCategories as $tc)
                    <tr x-data="{ editing: false }">
                        <template x-if="!editing"><td class="px-4 py-3 text-sm font-medium">{{ $tc->name }}</td></template>
                        <template x-if="editing">
                            <td colspan="1" class="px-4 py-3">
                                <form method="POST" action="{{ route('master.ticket-category.update', $tc) }}" class="flex gap-2">
                                    @csrf @method('PUT')
                                    <input name="name" value="{{ $tc->name }}" required class="input-field text-sm py-1">
                                    <button type="submit" class="text-green-600 text-sm font-bold">Save</button>
                                </form>
                            </td>
                        </template>
                        <td class="px-4 py-3 text-right">
                            <template x-if="!editing">
                                <div class="flex gap-2 justify-end">
                                    <button @click="editing = true" class="text-brand-600 text-sm">Edit</button>
                                    <form method="POST" action="{{ route('master.ticket-category.destroy', $tc) }}" onsubmit="return confirm('Delete?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 text-sm">Delete</button>
                                    </form>
                                </div>
                            </template>
                            <template x-if="editing"><button @click="editing = false" class="text-gray-500 text-sm">Cancel</button></template>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- ACTIVITY CATEGORIES -->
    <div x-show="tab === 'activities'" class="grid md:grid-cols-3 gap-6" style="display:none;">
        <div class="md:col-span-1 bg-white rounded-xl shadow-sm border border-gray-100 p-6 h-fit">
            <h3 class="font-semibold text-gray-900 mb-4">Add Activity Category</h3>
            <form method="POST" action="{{ route('master.activity-category') }}" class="space-y-4">
                @csrf
                <div><label class="label-text">Name</label><input name="name" required class="input-field"></div>
                <button class="btn-primary">Save</button>
            </form>
        </div>
        <div class="md:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50"><tr><th class="px-4 py-3 text-left text-xs font-semibold text-gray-500">Name</th><th class="px-4 py-3 text-right text-xs font-semibold text-gray-500">Actions</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($activityCategories as $ac)
                    <tr x-data="{ editing: false }">
                        <template x-if="!editing"><td class="px-4 py-3 text-sm font-medium">{{ $ac->name }}</td></template>
                        <template x-if="editing">
                            <td colspan="1" class="px-4 py-3">
                                <form method="POST" action="{{ route('master.activity-category.update', $ac) }}" class="flex gap-2">
                                    @csrf @method('PUT')
                                    <input name="name" value="{{ $ac->name }}" required class="input-field text-sm py-1">
                                    <button type="submit" class="text-green-600 text-sm font-bold">Save</button>
                                </form>
                            </td>
                        </template>
                        <td class="px-4 py-3 text-right">
                            <template x-if="!editing">
                                <div class="flex gap-2 justify-end">
                                    <button @click="editing = true" class="text-brand-600 text-sm">Edit</button>
                                    <form method="POST" action="{{ route('master.activity-category.destroy', $ac) }}" onsubmit="return confirm('Delete?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 text-sm">Delete</button>
                                    </form>
                                </div>
                            </template>
                            <template x-if="editing"><button @click="editing = false" class="text-gray-500 text-sm">Cancel</button></template>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
