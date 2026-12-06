@extends('layouts.account')
@section('title', 'My Account')
@section('account')
<div class="rounded-2xl bg-gradient-to-r from-brand-600 to-purple-600 text-white p-6 mb-6">
    <h1 class="text-2xl font-bold">Hello, Demo User</h1>
    <p class="text-brand-100 text-sm mt-1">Manage your personal details, addresses and password.</p>
</div>
<div class="grid gap-4 md:grid-cols-2">
    <div class="bg-white rounded-xl border p-5 text-sm">
        <div class="flex justify-between items-center mb-3"><h2 class="font-semibold text-base">Account details</h2><a href="{{ route('profile.edit') }}" class="text-indigo-600">Edit</a></div>
        <dl class="space-y-2">
            <div class="flex justify-between"><dt class="text-gray-500">Name</dt><dd>Demo User</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Email</dt><dd>user@example.com</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Phone</dt><dd>+855 12 345 678</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Member since</dt><dd>Nov 2026</dd></div>
        </dl>
    </div>
    <div class="bg-white rounded-xl border p-5 text-sm">
        <div class="flex justify-between items-center mb-3"><h2 class="font-semibold text-base">Default address</h2><a href="{{ route('account.addresses') }}" class="text-indigo-600">Manage</a></div>
        <div>Demo User</div><div>#12, Street 271</div><div>Phnom Penh 12000, Cambodia</div>
    </div>
    <div class="bg-white rounded-xl border p-5 text-sm md:col-span-2 flex items-center justify-between">
        <div><h2 class="font-semibold text-base">Password & security</h2><p class="text-gray-500 mt-1">Keep your account safe by updating your password regularly.</p></div>
        <a href="{{ route('profile.edit') }}" class="bg-indigo-600 text-white rounded-lg px-4 py-2 whitespace-nowrap">Change password</a>
    </div>
</div>
@endsection
