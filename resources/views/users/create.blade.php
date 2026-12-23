@extends('layouts.app')
@section('title', 'New User')
@section('header', 'Create New User Account')

@section('content')
<div class="max-w-3xl mx-auto animate-fade-in">
    <form method="POST" action="{{ route('users.store') }}" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        @csrf
        
        <div class="p-6 sm:p-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <!-- Personal Info -->
                <div class="md:col-span-2 border-b border-gray-100 pb-4 mb-2">
                    <h3 class="text-lg font-semibold text-gray-900">Personal Information</h3>
                </div>

                <div>
                    <label class="label-text">Full Name <span class="text-red-500">*</span></label>
                    <input name="name" value="{{ old('name') }}" required class="input-field" placeholder="e.g. Abebe Kebede">
                    @error('name') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                
                <div>
                    <label class="label-text">Email Address <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="input-field" placeholder="name@tntconstruction.com">
                    @error('email') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <!-- Account Security -->
                <div class="md:col-span-2 border-b border-gray-100 pb-4 mb-2 mt-4">
                    <h3 class="text-lg font-semibold text-gray-900">Account Security & Role</h3>
                </div>

                <div>
                    <label class="label-text">Password <span class="text-red-500">*</span></label>
                    <input type="password" name="password" required class="input-field" placeholder="Minimum 8 characters">
                    @error('password') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="label-text">Assign Role <span class="text-red-500">*</span></label>
                    <select name="role" required class="input-field">
                        <option value="">Select a Role...</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->name }}" @selected(old('role')==$role->name)>{{ $role->name }}</option>
                        @endforeach
                    </select>
                    @error('role') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="label-text">Department</label>
                    <select name="department_id" class="input-field">
                        <option value="">Unassigned</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" @selected(old('department_id')==$dept->id)>{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>

            </div>
        </div>

        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
            <a href="{{ route('users.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</a>
            <button type="submit" class="px-6 py-2 text-sm font-medium text-white bg-brand-600 rounded-lg hover:bg-brand-700 focus:ring-4 focus:ring-brand-500/20">Create User</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        new TomSelect('select[name="department_id"]', {
            create: false,
            placeholder: "Type to search for a department..."
        });

        new TomSelect('select[name="role"]', {
            create: false,
            placeholder: "Type to search for a role..."
        });
    });
</script>
@endpush
