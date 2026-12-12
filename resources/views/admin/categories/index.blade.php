@extends('layouts.app')
@section('title', 'Categories')
@section('heading', 'Categories')
@section('role', 'Role: Admin')
@section('nav') @include('partials.admin-nav') @endsection
@section('content')
<div class="flex justify-between mb-4">
    <input type="text" placeholder="Search categories..." class="border rounded px-3 py-2 text-sm w-64">
    <a href="{{ route('admin.categories.create') }}" class="bg-indigo-600 text-white rounded px-4 py-2 text-sm">+ New Category</a>
</div>
<div class="bg-white rounded-xl border shadow-sm overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="text-gray-500 border-b">
            <tr>
                <th class="p-3">#</th>
                <th>Name</th>
                <th>Products</th>
                <th class="text-right p-3">Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($categories as $c)
            <tr class="border-b">
                <td class="p-3">{{ $c['id'] }}</td><td>{{ $c['name'] }}</td><td>{{ $c['slug'] }}</td><td>{{ $c['products'] }}</td>
                <td class="p-3 text-right space-x-3">
                    <a href="{{ route('admin.categories.edit', $c['id']) }}" class="text-indigo-600">Edit</a>
                    <form method="POST" action="{{ route('admin.categories.destroy', $c['id']) }}" class="inline" onsubmit="return confirm('Delete this category?')">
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
