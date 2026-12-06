@extends('layouts.app')
@section('title', 'Inventory')
@section('heading', 'Inventory Management')
@section('role', 'Role: Admin')
@section('nav') @include('partials.admin-nav') @endsection
@section('content')
@php $products = collect(\App\Support\DemoData::products()); $low = 15; @endphp
<div class="grid gap-4 sm:grid-cols-3 mb-6">
    <div class="bg-white rounded-xl border shadow-sm p-5"><div class="text-sm text-gray-500">Total units</div><div class="text-2xl font-bold">{{ $products->sum('stock') }}</div></div>
    <div class="bg-white rounded-xl border shadow-sm p-5"><div class="text-sm text-gray-500">Low stock (&le; {{ $low }})</div><div class="text-2xl font-bold text-yellow-600">{{ $products->where('stock', '<=', $low)->count() }}</div></div>
    <div class="bg-white rounded-xl border shadow-sm p-5"><div class="text-sm text-gray-500">Inventory value</div><div class="text-2xl font-bold">${{ number_format($products->sum(fn ($p) => $p['price'] * $p['stock']), 2) }}</div></div>
</div>
<form method="GET" class="flex flex-wrap gap-2 mb-4">
    <input name="q" placeholder="Search product..." class="border rounded px-3 py-2 text-sm">
    <select name="level" class="border rounded px-3 py-2 text-sm"><option value="">All levels</option><option>Low stock</option><option>In stock</option><option>Out of stock</option></select>
    <button class="bg-gray-800 text-white rounded px-4 py-2 text-sm">Filter</button>
</form>
<div class="bg-white rounded-xl border shadow-sm overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="text-gray-500 border-b"><tr><th class="p-3">Product</th><th>Category</th><th>Stock</th><th>Level</th><th class="p-3">Adjust stock</th></tr></thead>
        <tbody>
        @foreach ($products as $p)
            <tr class="border-b">
                <td class="p-3 flex items-center gap-3"><img src="{{ $p['image'] }}" class="w-10 h-10 rounded object-cover" alt="">{{ $p['name'] }}</td>
                <td>{{ $p['category'] }}</td><td class="font-medium">{{ $p['stock'] }}</td>
                <td>@if ($p['stock'] === 0)<span class="px-2 py-1 rounded text-xs bg-red-100 text-red-700">Out</span>
                    @elseif ($p['stock'] <= $low)<span class="px-2 py-1 rounded text-xs bg-yellow-100 text-yellow-700">Low</span>
                    @else<span class="px-2 py-1 rounded text-xs bg-green-100 text-green-700">OK</span>@endif</td>
                <td class="p-3">
                    <form method="POST" action="{{ route('admin.inventory.update', $p['id']) }}" class="flex gap-2">
                        @csrf @method('PATCH')
                        <input type="number" name="adjustment" placeholder="+10 / -5" class="w-24 border rounded px-2 py-1">
                        <input name="reason" placeholder="Reason" class="w-36 border rounded px-2 py-1">
                        <button class="text-indigo-600">Update</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
