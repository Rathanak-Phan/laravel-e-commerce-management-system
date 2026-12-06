@extends('layouts.app')
@section('title', 'Reviews')
@section('heading', 'Product Reviews')
@section('role', 'Role: Admin')
@section('nav') @include('partials.admin-nav') @endsection
@section('content')
<form method="GET" class="flex gap-2 mb-4">
    <select name="status" class="border rounded px-3 py-2 text-sm"><option value="">All status</option><option>Pending</option><option>Approved</option></select>
    <button class="bg-gray-800 text-white rounded px-4 py-2 text-sm">Filter</button>
</form>
<div class="bg-white rounded-xl border shadow-sm overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="text-gray-500 border-b"><tr><th class="p-3">Product</th><th>User</th><th>Rating</th><th>Comment</th><th>Date</th><th>Status</th><th class="p-3 text-right">Actions</th></tr></thead>
        <tbody>
        @foreach (\App\Support\DemoData::reviews() as $r)
            <tr class="border-b">
                <td class="p-3">{{ $r['product'] }}</td><td>{{ $r['user'] }}</td>
                <td class="text-yellow-500"><x-stars :rating="$r['rating']" /></td>
                <td class="max-w-xs">{{ $r['comment'] }}</td><td>{{ $r['date'] }}</td>
                <td><span class="px-2 py-1 rounded text-xs {{ $r['status'] === 'Approved' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">{{ $r['status'] }}</span></td>
                <td class="p-3 text-right space-x-3">
                    @if ($r['status'] === 'Pending')
                        <form method="POST" action="{{ route('admin.reviews.approve', $r['id']) }}" class="inline">@csrf @method('PATCH')<button class="text-green-600">Approve</button></form>
                    @endif
                    <form method="POST" action="{{ route('admin.reviews.destroy', $r['id']) }}" class="inline" onsubmit="return confirm('Delete this review?')">@csrf @method('DELETE')<button class="text-red-600">Delete</button></form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
