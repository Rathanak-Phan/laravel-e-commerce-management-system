@extends('layouts.app')
@php $editing = isset($product); @endphp
@section('title', $editing ? 'Edit Product' : 'New Product')
@section('heading', $editing ? 'Edit Product' : 'New Product')
@section('role', 'Role: Admin')
@section('nav') @include('partials.admin-nav') @endsection
@section('content')
<form method="POST" enctype="multipart/form-data" action="{{ $editing ? route('admin.products.update', $product['id']) : route('admin.products.store') }}" class="bg-white rounded-xl border shadow-sm p-6 max-w-3xl grid gap-4 md:grid-cols-2">
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="md:col-span-2">
        <label class="block text-sm mb-1">Name</label>
        <input type="text" name="name" value="{{ $product['name'] ?? '' }}" required class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm mb-1">Category</label>
        <select name="category_id" class="w-full border rounded px-3 py-2">
            @foreach (\App\Support\DemoData::categories() as $c)
                <option value="{{ $c['id'] }}" @selected(($product['category'] ?? '') === $c['name'])>{{ $c['name'] }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm mb-1">Status</label>
        <select name="status" class="w-full border rounded px-3 py-2">
            <option @selected(($product['status'] ?? '') === 'Active')>Active</option>
            <option @selected(($product['status'] ?? '') === 'Inactive')>Inactive</option>
        </select>
    </div>
    <div>
        <label class="block text-sm mb-1">Price ($)</label>
        <input type="number" step="0.01" name="price" value="{{ $product['price'] ?? '' }}" class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm mb-1">Stock</label>
        <input type="number" name="stock" value="{{ $product['stock'] ?? '' }}" class="w-full border rounded px-3 py-2">
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm mb-1">Description</label>
        <textarea name="description" rows="4" class="w-full border rounded px-3 py-2">{{ $product['description'] ?? '' }}</textarea>
    </div>
    <div class="md:col-span-2">
        <label class="block text-sm mb-1">Product Image</label>
        <div class="flex items-center gap-4">
            <img id="preview" src="{{ $product['image'] ?? 'https://placehold.co/160x120?text=No+image' }}" class="w-40 h-28 object-cover rounded border" alt="Preview">
            <input type="file" name="image" accept="image/*" class="text-sm"
                   onchange="document.getElementById('preview').src = URL.createObjectURL(this.files[0])">
        </div>
    </div>
    <div class="md:col-span-2 flex gap-3">
        <button class="bg-indigo-600 text-white rounded px-4 py-2 text-sm">Save</button>
        <a href="{{ route('admin.products.index') }}" class="px-4 py-2 text-sm text-gray-600">Cancel</a>
    </div>
</form>
@endsection
