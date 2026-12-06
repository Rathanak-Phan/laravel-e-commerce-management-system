@extends('layouts.shop')
@section('title', 'Shopping Cart')
@section('content')
@php
    $items = collect(\App\Support\DemoData::products())->take(3)->map(fn ($p) => $p + ['qty' => 1 + $p['id'] % 3]);
    $subtotal = $items->sum(fn ($i) => $i['price'] * $i['qty']);
    $shipping = 5;
@endphp
<h1 class="text-2xl font-bold mb-4">Shopping Cart</h1>
@if ($items->isEmpty())
    <div class="bg-white rounded-xl border shadow-sm p-10 text-center text-gray-500">
        Your cart is empty. <a href="{{ route('shop.index') }}" class="text-indigo-600">Continue shopping</a>
    </div>
@else
<div class="grid gap-6 lg:grid-cols-3">
    <div class="lg:col-span-2 bg-white rounded-xl border shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-gray-500 border-b"><tr><th class="p-3">Product</th><th>Price</th><th>Quantity</th><th>Total</th><th></th></tr></thead>
            <tbody>
            @foreach ($items as $i)
                <tr class="border-b">
                    <td class="p-3 flex items-center gap-3">
                        <img src="{{ $i['image'] }}" class="w-16 h-16 object-cover rounded" alt="">
                        <div>
                            <a href="{{ route('shop.show', $i['id']) }}" class="font-medium">{{ $i['name'] }}</a>
                            <div class="text-xs text-gray-500">{{ $i['category'] }}</div>
                        </div>
                    </td>
                    <td>${{ number_format($i['price'], 2) }}</td>
                    <td>
                        <form method="POST" action="{{ route('cart.update', $i['id']) }}" class="flex items-center gap-1">
                            @csrf @method('PATCH')
                            <div x-data="{ qty: {{ $i['qty'] }} }" class="inline-flex items-center border rounded-lg overflow-hidden bg-white">
                                <button type="button" @click="qty = Math.max(1, qty - 1)" class="w-8 h-8 text-gray-600 hover:bg-gray-100">&minus;</button>
                                <input type="number" name="quantity" x-model.number="qty" min="1" class="w-12 h-8 text-center border-0 p-0 focus:ring-0 [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none">
                                <button type="button" @click="qty++" class="w-8 h-8 text-gray-600 hover:bg-gray-100">+</button>
                            </div>
                            <button class="text-indigo-600 text-xs font-medium ml-2">Update</button>
                        </form>
                    </td>
                    <td class="font-medium">${{ number_format($i['price'] * $i['qty'], 2) }}</td>
                    <td class="pr-3">
                        <form method="POST" action="{{ route('cart.destroy', $i['id']) }}">
                            @csrf @method('DELETE')
                            <button class="text-red-600">Remove</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <aside class="bg-white rounded-xl border shadow-sm p-5 h-fit text-sm space-y-3">
        <h2 class="font-semibold text-base">Order Summary</h2>
        <div class="flex justify-between"><span>Subtotal</span><span>${{ number_format($subtotal, 2) }}</span></div>
        <form method="POST" action="{{ route('cart.coupon') }}" class="flex gap-2">
            @csrf
            <input name="code" placeholder="Coupon code" class="flex-1 border rounded px-3 py-2 uppercase">
            <button class="bg-gray-800 text-white rounded px-3">Apply</button>
        </form>
        <div class="flex justify-between text-green-600"><span>Discount (WELCOME10)</span><span>-${{ number_format($subtotal * 0.1, 2) }}</span></div>
        <div class="flex justify-between"><span>Shipping</span><span>${{ number_format($shipping, 2) }}</span></div>
        <div class="flex justify-between font-bold border-t pt-3"><span>Total</span><span>${{ number_format($subtotal * 0.9 + $shipping, 2) }}</span></div>
        <a href="{{ route('checkout.index') }}" class="block text-center w-full bg-indigo-600 text-white rounded py-2">Proceed to Checkout</a>
        <form method="POST" action="{{ route('cart.clear') }}">
            @csrf @method('DELETE')
            <button class="w-full text-red-600 text-xs">Clear cart</button>
        </form>
    </aside>
</div>
@endif
@endsection
