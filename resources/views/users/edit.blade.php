@extends('layouts.app')
@section('title', 'Edit User')
@section('header', 'Edit User: ' . $user->name)

@section('content')
<div class="max-w-3xl mx-auto animate-fade-in">
    <form method="POST" action="{{ route('users.update', $user) }}" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        @csrf @method('PUT')
        
        <div class="p-6 sm:p-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <div class="md:col-span-2 border-b border-gray-100 pb-4 mb-2">
                    <h3 class="text-lg font-semibold text-gray-900">Personal Information</h3>
                </div>

                <div>
                    <label class="label-text">Full Name <span class="text-red-500">*</span></label>
                    <input name="name" value="{{ old('name', $user->name) }}" required class="input-field">
                    @error('name') <p class="error-text">{{ $message }}</p> @enderror
                </div>
                
                <div>
                    <label class="label-text">Email Address <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="input-field">
                    @error('email') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2 border-b border-gray-100 pb-4 mb-2 mt-4">
                    <h3 class="text-lg font-semibold text-gray-900">Account Security & Role</h3>
                </div>

                <div>
                    <label class="label-text">New Password</label>
                    <input type="password" name="password" class="input-field" placeholder="Leave blank to keep current password">
                </div>

                <div>
                    <label class="label-text">Assign Role <span class="text-red-500">*</span></label>
                    <select name="role" required class="input-field">
                        @foreach($roles as $role)
                            <option value="{{ $role->name }}" @selected($user->hasRole($role->name))>{{ $role->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="label-text">Department</label>
                    <select name="department_id" class="input-field">
                        <option value="">Unassigned</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" @selected($user->department_id==$dept->id)>{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="label-text">Account Status</label>
                    <select name="is_active" class="input-field">
                        <option value="1" @selected($user->is_active)>Active (Can login)</option>
                        <option value="0" @selected(!$user->is_active)>Inactive (Suspended)</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
            <a href="{{ route('users.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</a>
            <button type="submit" class="px-6 py-2 text-sm font-medium text-white bg-brand-600 rounded-lg hover:bg-brand-700 focus:ring-4 focus:ring-brand-500/20">Update User</button>
        </div>
    </form>
</div>
@endsection
