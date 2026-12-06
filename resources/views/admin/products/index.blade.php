@extends('layouts.app')
@section('title', 'Products')
@section('heading', 'Products')
@section('role', 'Role: Admin')
@section('nav') @include('partials.admin-nav') @endsection
@section('content')
<div class="flex flex-wrap gap-3 justify-between mb-4">
    <form method="GET" class="flex flex-wrap gap-2">
        <input type="text" name="q" placeholder="Search products..." class="border rounded px-3 py-2 text-sm">
        <select name="category" class="border rounded px-3 py-2 text-sm">
            <option value="">All categories</option>
            @foreach (\App\Support\DemoData::categories() as $c)<option>{{ $c['name'] }}</option>@endforeach
        </select>
        <select name="status" class="border rounded px-3 py-2 text-sm">
            <option value="">All status</option><option>Active</option><option>Inactive</option>
        </select>
        <button class="bg-gray-800 text-white rounded px-4 py-2 text-sm">Filter</button>
    </form>
    <a href="{{ route('admin.products.create') }}" class="bg-indigo-600 text-white rounded px-4 py-2 text-sm">+ New Product</a>
</div>
<div class="bg-white rounded-xl border shadow-sm overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="text-gray-500 border-b"><tr><th class="p-3">Image</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th class="text-right p-3">Actions</th></tr></thead>
        <tbody>
        @foreach (\App\Support\DemoData::products() as $p)
            <tr class="border-b">
                <td class="p-3"><img src="{{ $p['image'] }}" class="w-12 h-12 object-cover rounded" alt=""></td>
                <td>{{ $p['name'] }}</td><td>{{ $p['category'] }}</td>
                <td>${{ number_format($p['price'], 2) }}</td><td>{{ $p['stock'] }}</td>
                <td><span class="px-2 py-1 rounded text-xs {{ $p['status'] === 'Active' ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600' }}">{{ $p['status'] }}</span></td>
                <td class="p-3 text-right space-x-3">
                    <a href="{{ route('shop.show', $p['id']) }}" class="text-gray-600">View</a>
                    <a href="{{ route('admin.products.edit', $p['id']) }}" class="text-indigo-600">Edit</a>
                    <form method="POST" action="{{ route('admin.products.destroy', $p['id']) }}" class="inline" onsubmit="return confirm('Delete this product?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
