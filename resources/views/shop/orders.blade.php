@extends('layouts.shop')
@section('title', 'My Orders')
@section('content')
<h1 class="text-2xl font-bold mb-4">My Orders</h1>
<div class="bg-white rounded-xl border shadow-sm overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="text-gray-500 border-b"><tr><th class="p-3">Order</th><th>Date</th><th>Items</th><th>Total</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @foreach (\App\Support\DemoData::orders() as $o)
            <tr class="border-b">
                <td class="p-3 font-medium">{{ $o['number'] }}</td><td>{{ $o['date'] }}</td><td>{{ count($o['items']) }}</td>
                <td>${{ number_format($o['total'], 2) }}</td>
                <td><span class="px-2 py-1 rounded text-xs {{ \App\Support\DemoData::statusClass($o['status']) }}">{{ $o['status'] }}</span></td>
                <td class="pr-3"><a href="{{ route('orders.show', $o['id']) }}" class="text-indigo-600">Track</a></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
