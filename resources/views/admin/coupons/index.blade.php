@extends('layouts.app')
@section('title', 'Coupons')
@section('heading', 'Coupons & Discounts')
@section('role', 'Role: Admin')
@section('nav') @include('partials.admin-nav') @endsection
@section('content')
<div class="flex justify-end mb-4"><a href="{{ route('admin.coupons.create') }}" class="bg-indigo-600 text-white rounded px-4 py-2 text-sm">+ New Coupon</a></div>
<div class="bg-white rounded-xl border shadow-sm overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="text-gray-500 border-b"><tr><th class="p-3">Code</th><th>Discount</th><th>Min. order</th><th>Used</th><th>Expires</th><th>Status</th><th class="p-3 text-right">Actions</th></tr></thead>
        <tbody>
        @foreach (\App\Support\DemoData::coupons() as $c)
            <tr class="border-b">
                <td class="p-3 font-mono font-medium">{{ $c['code'] }}</td>
                <td>{{ $c['type'] === 'Percent' ? $c['value'].'%' : '$'.$c['value'] }}</td>
                <td>${{ $c['min'] }}</td><td>{{ $c['used'] }} / {{ $c['limit'] }}</td><td>{{ $c['expires'] }}</td>
                <td><span class="px-2 py-1 rounded text-xs {{ $c['status'] === 'Active' ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600' }}">{{ $c['status'] }}</span></td>
                <td class="p-3 text-right space-x-3">
                    <a href="{{ route('admin.coupons.edit', $c['id']) }}" class="text-indigo-600">Edit</a>
                    <form method="POST" action="{{ route('admin.coupons.destroy', $c['id']) }}" class="inline" onsubmit="return confirm('Delete this coupon?')">@csrf @method('DELETE')<button class="text-red-600">Delete</button></form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
