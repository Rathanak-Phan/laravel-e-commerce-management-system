@extends('layouts.app')
@section('title', 'Orders')
@section('heading', 'Orders')
@section('role', 'Role: Admin')
@section('nav') @include('partials.admin-nav') @endsection
@section('content')
<form method="GET" class="flex flex-wrap gap-2 mb-4">
    <input type="text" name="q" placeholder="Order # or customer..." class="border rounded px-3 py-2 text-sm">
    <select name="status" class="border rounded px-3 py-2 text-sm">
        <option value="">All status</option>
        @foreach (['Pending','Processing','Shipped','Delivered','Cancelled'] as $s)<option>{{ $s }}</option>@endforeach
    </select>
    <input type="date" name="date" class="border rounded px-3 py-2 text-sm">
    <button class="bg-gray-800 text-white rounded px-4 py-2 text-sm">Filter</button>
</form>
<div class="bg-white rounded-xl border shadow-sm overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="text-gray-500 border-b"><tr><th class="p-3">Order</th><th>Customer</th><th>Date</th><th>Total</th><th>Payment</th><th>Status</th><th class="p-3 text-right">Actions</th></tr></thead>
        <tbody>
        @foreach (\App\Support\DemoData::orders() as $o)
            <tr class="border-b">
                <td class="p-3 font-medium">{{ $o['number'] }}</td><td>{{ $o['customer'] }}</td><td>{{ $o['date'] }}</td>
                <td>${{ number_format($o['total'], 2) }}</td><td>{{ $o['payment'] }}</td>
                <td><span class="px-2 py-1 rounded text-xs {{ \App\Support\DemoData::statusClass($o['status']) }}">{{ $o['status'] }}</span></td>
                <td class="p-3 text-right"><a href="{{ route('admin.orders.show', $o['id']) }}" class="text-indigo-600">Manage</a></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
