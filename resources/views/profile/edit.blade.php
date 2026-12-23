@extends('layouts.app')
@section('title', 'My Profile')
@section('header', 'My Profile')

@section('content')
<div class="max-w-3xl mx-auto space-y-6 animate-fade-in">
    
    <!-- Profile Info -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-900 border-b border-gray-100 pb-3 mb-4">Personal Information</h3>
        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf @method('PATCH')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div><label class="label-text">Full Name</label><input name="name" value="{{ old('name', $user->name) }}" required class="input-field"></div>
                <div><label class="label-text">Email Address</label><input type="email" name="email" value="{{ old('email', $user->email) }}" required class="input-field"></div>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="btn-primary w-auto px-6 py-2">Save Changes</button>
            </div>
        </form>
    </div>

    <!-- Password Update -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-lg font-semibold text-gray-900 border-b border-gray-100 pb-3 mb-4">Update Password</h3>
        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div><label class="label-text">Current Password</label><input type="password" name="current_password" required class="input-field"></div>
                <div><label class="label-text">New Password</label><input type="password" name="password" required class="input-field"></div>
                <div><label class="label-text">Confirm Password</label><input type="password" name="password_confirmation" required class="input-field"></div>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="btn-primary w-auto px-6 py-2">Update Password</button>
            </div>
        </form>
    </div>
</div>
@endsection
