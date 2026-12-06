@extends('layouts.account')
@section('title', 'Addresses')
@section('account')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-xl font-bold">Saved Addresses</h1>
    <button type="button" onclick="document.getElementById('new-address').classList.toggle('hidden')" class="bg-indigo-600 text-white rounded-lg px-4 py-2 text-sm">+ Add address</button>
</div>
<form id="new-address" method="POST" action="{{ route('account.addresses.store') }}" class="hidden bg-white rounded-xl border p-5 mb-4 grid gap-3 md:grid-cols-2 text-sm">
    @csrf
    <input name="name" placeholder="Full name" class="border rounded px-3 py-2">
    <input name="phone" placeholder="Phone" class="border rounded px-3 py-2">
    <input name="address" placeholder="Address" class="border rounded px-3 py-2 md:col-span-2">
    <input name="city" placeholder="City" class="border rounded px-3 py-2">
    <input name="postal_code" placeholder="Postal code" class="border rounded px-3 py-2">
    <button class="bg-indigo-600 text-white rounded-lg px-4 py-2 md:col-span-2">Save address</button>
</form>
<div class="grid gap-4 sm:grid-cols-2">
    @foreach ([['Home', true, '#12, Street 271', 'Phnom Penh 12000'], ['Office', false, 'Building A, Norodom Blvd', 'Phnom Penh 12301']] as [$label, $default, $line, $city])
        <div class="bg-white rounded-xl border p-5 text-sm">
            <div class="flex justify-between mb-2">
                <span class="font-semibold">{{ $label }}</span>
                @if ($default)<span class="px-2 py-0.5 rounded text-xs bg-green-100 text-green-700">Default</span>@endif
            </div>
            <div>Demo User &middot; +855 12 345 678</div><div>{{ $line }}</div><div>{{ $city }}, Cambodia</div>
            <div class="flex gap-4 mt-3">
                <a href="#" class="text-indigo-600">Edit</a>
                <form method="POST" action="{{ route('account.addresses.destroy', 1) }}">@csrf @method('DELETE')<button class="text-red-600">Delete</button></form>
            </div>
        </div>
    @endforeach
</div>
@endsection
