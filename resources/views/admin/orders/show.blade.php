@extends('layouts.app')
@section('title', 'Order '.$order['number'])
@section('heading', 'Order '.$order['number'])
@section('role', 'Role: Admin')
@section('nav') @include('partials.admin-nav') @endsection
@section('content')
<a href="{{ route('admin.orders.index') }}" class="text-sm text-indigo-600">&larr; All orders</a>
<div class="grid gap-6 lg:grid-cols-3 mt-4">
    <div class="lg:col-span-2 bg-white rounded-xl border shadow-sm p-6">
        <h2 class="font-semibold mb-3">Items</h2>
        @foreach ($order['items'] as $i)
            <div class="flex items-center gap-3 py-2 border-b text-sm">
                <img src="{{ $i['image'] }}" class="w-14 h-14 object-cover rounded" alt="">
                <div class="flex-1">{{ $i['name'] }} <span class="text-gray-500">× {{ $i['qty'] }}</span></div>
                <div>${{ number_format($i['price'] * $i['qty'], 2) }}</div>
            </div>
        @endforeach
        <div class="text-sm text-right mt-3 space-y-1">
            <div>Subtotal: ${{ number_format($order['subtotal'], 2) }}</div>
            <div>Shipping: ${{ number_format($order['shipping'], 2) }}</div>
            <div class="font-bold">Total: ${{ number_format($order['total'], 2) }}</div>
        </div>
    </div>
    <div class="space-y-6">
        <div class="bg-white rounded-xl border shadow-sm p-6 text-sm">
            <h2 class="font-semibold mb-3">Update Status</h2>
            <form method="POST" action="{{ route('admin.orders.update', $order['id']) }}" class="space-y-3">
                @csrf @method('PATCH')
                <select name="status" class="w-full border rounded px-3 py-2">
                    @foreach (['Pending','Processing','Shipped','Delivered','Cancelled'] as $s)
                        <option @selected($order['status'] === $s)>{{ $s }}</option>
                    @endforeach
                </select>
                <button class="w-full bg-indigo-600 text-white rounded py-2">Save</button>
            </form>
        </div>
        <div class="bg-white rounded-xl border shadow-sm p-6 text-sm">
            <h2 class="font-semibold mb-3">Customer</h2>
            <div>{{ $order['customer'] }}</div><div class="text-gray-500">{{ $order['email'] }}</div>
            <div class="mt-2 text-gray-500">Payment: {{ $order['payment'] }}</div>
        </div>
        <div class="bg-white rounded-xl border shadow-sm p-6 text-sm">
            <h2 class="font-semibold mb-3">Shipping Address</h2>
            <div>{{ $order['address']['name'] }}</div><div>{{ $order['address']['phone'] }}</div>
            <div>{{ $order['address']['line'] }}</div>
            <div>{{ $order['address']['city'] }} {{ $order['address']['postal'] }}</div>
            <div>{{ $order['address']['country'] }}</div>
        </div>
    </div>
</div>
@endsection
