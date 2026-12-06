@extends('layouts.shop')
@section('title', 'Checkout')
@section('content')
@php
    $items = collect(\App\Support\DemoData::products())->take(3)->map(fn ($p) => $p + ['qty' => 1 + $p['id'] % 3]);
    $subtotal = $items->sum(fn ($i) => $i['price'] * $i['qty']);
    $shipping = 5;
    $field = 'w-full border rounded px-3 py-2';
@endphp
<h1 class="text-2xl font-bold mb-4">Checkout</h1>
<form method="POST" action="{{ route('checkout.place') }}" class="grid gap-6 lg:grid-cols-3">
    @csrf
    <div class="lg:col-span-2 space-y-6">
        <section class="bg-white rounded-xl border shadow-sm p-6">
            <h2 class="font-semibold mb-4">Shipping Address</h2>
            <div class="grid gap-4 md:grid-cols-2 text-sm">
                <div><label class="block mb-1">Full name</label><input name="name" required class="{{ $field }}"></div>
                <div><label class="block mb-1">Phone</label><input name="phone" required class="{{ $field }}"></div>
                <div class="md:col-span-2"><label class="block mb-1">Address</label><input name="address" required class="{{ $field }}"></div>
                <div><label class="block mb-1">City</label><input name="city" required class="{{ $field }}"></div>
                <div><label class="block mb-1">Postal code</label><input name="postal_code" class="{{ $field }}"></div>
                <div class="md:col-span-2"><label class="block mb-1">Country</label><input name="country" value="Cambodia" class="{{ $field }}"></div>
                <div class="md:col-span-2"><label class="block mb-1">Order notes (optional)</label><textarea name="notes" rows="2" class="{{ $field }}"></textarea></div>
            </div>
        </section>
        <section class="bg-white rounded-xl border shadow-sm p-6 text-sm space-y-2">
            <h2 class="font-semibold mb-2">Payment Method</h2>
            <label class="flex items-center gap-2"><input type="radio" name="payment" value="cod" checked> Cash on delivery</label>
            <label class="flex items-center gap-2"><input type="radio" name="payment" value="card"> Credit / debit card</label>
            <label class="flex items-center gap-2"><input type="radio" name="payment" value="bank"> Bank transfer</label>
        </section>
    </div>
    <aside class="bg-white rounded-xl border shadow-sm p-5 h-fit text-sm space-y-3">
        <h2 class="font-semibold text-base">Order Summary</h2>
        @foreach ($items as $i)
            <div class="flex justify-between gap-2"><span>{{ $i['name'] }} × {{ $i['qty'] }}</span><span>${{ number_format($i['price'] * $i['qty'], 2) }}</span></div>
        @endforeach
        <div class="flex justify-between border-t pt-3"><span>Subtotal</span><span>${{ number_format($subtotal, 2) }}</span></div>
        <div class="flex justify-between text-green-600"><span>Discount (WELCOME10)</span><span>-${{ number_format($subtotal * 0.1, 2) }}</span></div>
        <div class="flex justify-between"><span>Shipping</span><span>${{ number_format($shipping, 2) }}</span></div>
        <div class="flex justify-between font-bold border-t pt-3"><span>Total</span><span>${{ number_format($subtotal * 0.9 + $shipping, 2) }}</span></div>
        <button class="w-full bg-indigo-600 text-white rounded py-2">Place Order</button>
        <a href="{{ route('cart.index') }}" class="block text-center text-gray-500">Back to cart</a>
    </aside>
</form>
@endsection
