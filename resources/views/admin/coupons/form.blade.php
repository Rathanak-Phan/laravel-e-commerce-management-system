@extends('layouts.app')
@php $editing = isset($coupon); $f = 'w-full border rounded px-3 py-2'; @endphp
@section('title', $editing ? 'Edit Coupon' : 'New Coupon')
@section('heading', $editing ? 'Edit Coupon' : 'New Coupon')
@section('role', 'Role: Admin')
@section('nav') @include('partials.admin-nav') @endsection
@section('content')
<form method="POST" action="{{ $editing ? route('admin.coupons.update', $coupon['id']) : route('admin.coupons.store') }}" class="bg-white rounded-xl border shadow-sm p-6 max-w-2xl grid gap-4 md:grid-cols-2 text-sm">
    @csrf
    @if ($editing) @method('PUT') @endif
    <div><label class="block mb-1">Code</label><input name="code" value="{{ $coupon['code'] ?? '' }}" required class="{{ $f }} uppercase"></div>
    <div><label class="block mb-1">Type</label>
        <select name="type" class="{{ $f }}"><option @selected(($coupon['type'] ?? '') === 'Percent')>Percent</option><option @selected(($coupon['type'] ?? '') === 'Fixed')>Fixed</option></select></div>
    <div><label class="block mb-1">Value</label><input type="number" step="0.01" name="value" value="{{ $coupon['value'] ?? '' }}" class="{{ $f }}"></div>
    <div><label class="block mb-1">Minimum order ($)</label><input type="number" name="min" value="{{ $coupon['min'] ?? 0 }}" class="{{ $f }}"></div>
    <div><label class="block mb-1">Usage limit</label><input type="number" name="limit" value="{{ $coupon['limit'] ?? '' }}" class="{{ $f }}"></div>
    <div><label class="block mb-1">Expires on</label><input type="date" name="expires" value="{{ $coupon['expires'] ?? '' }}" class="{{ $f }}"></div>
    <div class="md:col-span-2 flex gap-3">
        <button class="bg-indigo-600 text-white rounded px-4 py-2">Save</button>
        <a href="{{ route('admin.coupons.index') }}" class="px-4 py-2 text-gray-600">Cancel</a>
    </div>
</form>
@endsection
