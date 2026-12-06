@extends('layouts.account')
@section('title', 'Profile')
@section('account')
@php $f = 'w-full border rounded px-3 py-2'; @endphp
<div class="grid gap-6">
    <form method="POST" action="{{ route('profile.update') }}" class="bg-white rounded-xl border p-6 space-y-4 text-sm">
        @csrf @method('PUT')
        <h2 class="font-semibold text-base">Profile Information</h2>
        <div><label class="block mb-1">Name</label><input name="name" value="Demo User" class="{{ $f }}"></div>
        <div><label class="block mb-1">Email</label><input type="email" name="email" value="user@example.com" class="{{ $f }}"></div>
        <button class="bg-indigo-600 text-white rounded-lg px-4 py-2">Save</button>
    </form>
    <form method="POST" action="{{ route('profile.password') }}" class="bg-white rounded-xl border p-6 space-y-4 text-sm">
        @csrf @method('PUT')
        <h2 class="font-semibold text-base">Change Password</h2>
        <div><label class="block mb-1">Current password</label><input type="password" name="current_password" class="{{ $f }}"></div>
        <div><label class="block mb-1">New password</label><input type="password" name="password" class="{{ $f }}"></div>
        <div><label class="block mb-1">Confirm new password</label><input type="password" name="password_confirmation" class="{{ $f }}"></div>
        <button class="bg-indigo-600 text-white rounded-lg px-4 py-2">Update Password</button>
    </form>
</div>
@endsection
