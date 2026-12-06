@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('heading', 'Dashboard')
@section('role', 'Role: Admin')
@section('nav') @include('partials.admin-nav') @endsection
@section('content')
@php
    use App\Support\DemoData;
    $stats = [
        ['Revenue', '$24,300', '+12%', 'dollar', 'bg-green-100 text-green-600'],
        ['Orders', '865', '+8%', 'clipboard', 'bg-blue-100 text-blue-600'],
        ['Products', '312', '+3', 'cube', 'bg-purple-100 text-purple-600'],
        ['Customers', '1,240', '+5%', 'users', 'bg-orange-100 text-orange-600'],
    ];
    $week = ['Mon' => 40, 'Tue' => 65, 'Wed' => 50, 'Thu' => 85, 'Fri' => 70, 'Sat' => 95, 'Sun' => 60];
    $lowStock = collect(DemoData::products())->sortBy('stock')->take(4);
@endphp

<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-900">Welcome back, Admin</h2>
    <p class="text-gray-500 text-sm">Here's what's happening in your store today.</p>
</div>

<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ($stats as [$label, $value, $trend, $icon, $color])
        <div class="bg-white rounded-xl border p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl flex items-center justify-center text-xl {{ $color }}"><x-icon :name="$icon" class="w-6 h-6" /></div>
            <div>
                <div class="text-sm text-gray-500">{{ $label }}</div>
                <div class="text-2xl font-bold text-gray-900">{{ $value }}</div>
                <div class="text-xs text-green-600">{{ $trend }} this month</div>
            </div>
        </div>
    @endforeach
</div>

<div class="grid gap-6 lg:grid-cols-3 mt-6">
    <div class="lg:col-span-2 bg-white rounded-xl border p-5">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-semibold">Sales this week</h3>
            <a href="{{ route('admin.reports.index') }}" class="text-sm text-indigo-600">Full report &rarr;</a>
        </div>
        <div class="flex items-end gap-3 h-44">
            @foreach ($week as $d => $v)
                <div class="flex-1 flex flex-col justify-end items-center h-full">
                    <div class="w-full rounded-t bg-indigo-500 hover:bg-indigo-600" style="height: {{ $v }}%" title="${{ $v * 40 }}"></div>
                    <div class="text-xs text-gray-500 mt-1">{{ $d }}</div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="bg-white rounded-xl border p-5">
        <h3 class="font-semibold mb-4">Quick actions</h3>
        <div class="grid gap-2 text-sm">
            <a href="{{ route('admin.products.create') }}" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-center">+ Add product</a>
            <a href="{{ route('admin.categories.create') }}" class="px-4 py-2 rounded-lg border text-center hover:bg-gray-50">+ Add category</a>
            <a href="{{ route('admin.coupons.create') }}" class="px-4 py-2 rounded-lg border text-center hover:bg-gray-50">+ Create coupon</a>
            <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 rounded-lg border text-center hover:bg-gray-50">View orders</a>
        </div>
    </div>
</div>

<div class="grid gap-6 lg:grid-cols-3 mt-6">
    <div class="lg:col-span-2 bg-white rounded-xl border p-5">
        <div class="flex justify-between items-center mb-3">
            <h3 class="font-semibold">Recent orders</h3>
            <a href="{{ route('admin.orders.index') }}" class="text-sm text-indigo-600">View all</a>
        </div>
        <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-gray-500 border-b"><tr><th class="py-2">Order</th><th>Customer</th><th>Total</th><th>Status</th></tr></thead>
            <tbody>
            @foreach (array_slice(DemoData::orders(), 0, 5) as $o)
                <tr class="border-b last:border-0">
                    <td class="py-2"><a href="{{ route('admin.orders.show', $o['id']) }}" class="text-indigo-600 font-medium">{{ $o['number'] }}</a></td>
                    <td>{{ $o['customer'] }}</td><td>${{ number_format($o['total'], 2) }}</td>
                    <td><span class="px-2 py-1 rounded text-xs {{ DemoData::statusClass($o['status']) }}">{{ $o['status'] }}</span></td>
                </tr>
            @endforeach
            </tbody>
        </table>
        </div>
    </div>
    <div class="bg-white rounded-xl border p-5">
        <div class="flex justify-between items-center mb-3">
            <h3 class="font-semibold">Low stock</h3>
            <a href="{{ route('admin.inventory.index') }}" class="text-sm text-indigo-600">Manage</a>
        </div>
        <ul class="space-y-3 text-sm">
            @foreach ($lowStock as $p)
                <li class="flex items-center gap-3">
                    <img src="{{ $p['image'] }}" class="w-10 h-10 rounded object-cover" alt="">
                    <div class="flex-1">{{ $p['name'] }}</div>
                    <span class="px-2 py-1 rounded text-xs bg-yellow-100 text-yellow-700">{{ $p['stock'] }} left</span>
                </li>
            @endforeach
        </ul>
    </div>
</div>
@endsection
