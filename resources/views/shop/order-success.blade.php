@extends('layouts.shop')
@section('title', 'Order Placed')
@section('content')
<div class="bg-white rounded-xl border shadow-sm p-10 text-center max-w-lg mx-auto">
    <div class="text-green-500 mb-3 flex justify-center"><x-icon name="check-circle" class="w-16 h-16"/></div>
    <h1 class="text-2xl font-bold">Thank you for your order!</h1>
    <p class="text-gray-600 mt-2">Your order <strong>#1001</strong> has been placed. We'll email you the confirmation.</p>
    <div class="flex justify-center gap-3 mt-6">
        <a href="{{ route('orders.show', 1001) }}" class="bg-indigo-600 text-white rounded px-5 py-2 text-sm">Track Order</a>
        <a href="{{ route('shop.index') }}" class="border rounded px-5 py-2 text-sm">Continue Shopping</a>
    </div>
</div>
@endsection
