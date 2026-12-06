@extends('layouts.app')
@php $editing = isset($category); @endphp
@section('title', $editing ? 'Edit Category' : 'New Category')
@section('heading', $editing ? 'Edit Category' : 'New Category')
@section('role', 'Role: Admin')
@section('nav') @include('partials.admin-nav') @endsection
@section('content')
<form method="POST" action="{{ $editing ? route('admin.categories.update', $category['id']) : route('admin.categories.store') }}" class="bg-white rounded-xl border shadow-sm p-6 max-w-xl space-y-4">
    @csrf
    @if ($editing) @method('PUT') @endif
    <div>
        <label class="block text-sm mb-1">Name</label>
        <input type="text" name="name" value="{{ $category['name'] ?? '' }}" required class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm mb-1">Slug</label>
        <input type="text" name="slug" value="{{ $category['slug'] ?? '' }}" class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm mb-1">Description</label>
        <textarea name="description" rows="3" class="w-full border rounded px-3 py-2"></textarea>
    </div>
    <div class="flex gap-3">
        <button class="bg-indigo-600 text-white rounded px-4 py-2 text-sm">Save</button>
        <a href="{{ route('admin.categories.index') }}" class="px-4 py-2 text-sm text-gray-600">Cancel</a>
    </div>
</form>
@endsection
