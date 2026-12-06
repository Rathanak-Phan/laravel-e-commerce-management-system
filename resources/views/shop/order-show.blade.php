@extends('layouts.shop')
@section('title', 'Order '.$order['number'])
@section('content')
@php
    $steps = \App\Support\DemoData::ORDER_STEPS;
    $current = array_search($order['status'], $steps);
@endphp
<a href="{{ route('orders.index') }}" class="text-sm text-indigo-600">&larr; My orders</a>
<div class="flex justify-between items-center mt-3 mb-4">
    <h1 class="text-2xl font-bold">Order {{ $order['number'] }}</h1>
    <span class="px-3 py-1 rounded text-sm {{ \App\Support\DemoData::statusClass($order['status']) }}">{{ $order['status'] }}</span>
</div>

<div class="bg-white rounded-xl border shadow-sm p-6 mb-6">
    <h2 class="font-semibold mb-4">Order Tracking</h2>
    @if ($order['status'] === 'Cancelled')
        <p class="text-red-600 text-sm">This order was cancelled.</p>
    @else
    <ol class="flex">
        @foreach ($steps as $k => $step)
            <li class="flex-1 text-center text-sm">
                <div class="mx-auto w-8 h-8 rounded-full flex items-center justify-center {{ $k <= $current ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-500' }}">@if ($k <= $current)<x-icon name="check" class="w-4 h-4"/>@else{{ $k + 1 }}@endif</div>
                <div class="mt-1 {{ $k <= $current ? 'font-medium' : 'text-gray-400' }}">{{ $step }}</div>
            </li>
        @endforeach
    </ol>
    @endif
</div>

<div class="grid gap-6 md:grid-cols-3">
    <div class="md:col-span-2 bg-white rounded-xl border shadow-sm p-6">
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
    <div class="bg-white rounded-xl border shadow-sm p-6 text-sm h-fit">
        <h2 class="font-semibold mb-3">Shipping Address</h2>
        <div>{{ $order['address']['name'] }}</div>
        <div>{{ $order['address']['phone'] }}</div>
        <div>{{ $order['address']['line'] }}</div>
        <div>{{ $order['address']['city'] }} {{ $order['address']['postal'] }}</div>
        <div>{{ $order['address']['country'] }}</div>
    </div>
</div>
@endsection
