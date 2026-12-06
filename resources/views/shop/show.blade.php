@extends('layouts.shop')
@section('title', $product['name'])
@section('content')
<a href="{{ route('shop.index') }}" class="text-sm text-indigo-600">&larr; Back to shop</a>
<div class="bg-white rounded-xl border shadow-sm p-6 mt-4 grid gap-8 md:grid-cols-2">
    <img src="{{ $product['image'] }}" class="w-full rounded-lg object-cover" alt="{{ $product['name'] }}">
    <div>
        <div class="text-sm text-gray-500">{{ $product['category'] }}</div>
        <h1 class="text-3xl font-bold mt-1">{{ $product['name'] }}</h1>
        <div class="text-2xl text-indigo-600 font-bold mt-3">${{ number_format($product['price'], 2) }}</div>
        <p class="text-gray-600 mt-4">{{ $product['description'] }}</p>
        <div class="mt-4 text-sm {{ $product['stock'] > 0 ? 'text-green-600' : 'text-red-600' }}">
            {{ $product['stock'] > 0 ? 'In stock ('.$product['stock'].' available)' : 'Out of stock' }}
        </div>
        <div class="flex items-center gap-3 mt-6">
            <form method="POST" action="{{ route('cart.store', $product['id']) }}" class="flex items-center gap-3">
                @csrf
                <div x-data="{ qty: 1 }" class="inline-flex items-center border rounded-lg overflow-hidden bg-white">
                                <button type="button" @click="qty = Math.max(1, qty - 1)" class="w-8 h-10 text-gray-600 hover:bg-gray-100">&minus;</button>
                                <input type="number" name="quantity" x-model.number="qty" min="1" class="w-12 h-10 text-center border-0 p-0 focus:ring-0 [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none">
                                <button type="button" @click="qty++" class="w-8 h-10 text-gray-600 hover:bg-gray-100">+</button>
                            </div>
                <button class="bg-indigo-600 text-white rounded px-6 py-2">Add to Cart</button>
            </form>
            <form method="POST" action="{{ route('wishlist.store', $product['id']) }}">
                @csrf
                <button class="border border-pink-500 text-pink-600 rounded px-4 py-2"><span class="inline-flex items-center gap-1"><x-icon name="heart" class="w-5 h-5"/>Wishlist</span></button>
            </form>
        </div>
    </div>
</div>

@php $reviews = collect(\App\Support\DemoData::reviews())->where('status', 'Approved'); @endphp
<div class="bg-white rounded-xl border shadow-sm p-6 mt-6">
    <h2 class="font-semibold text-lg mb-1">Customer Reviews</h2>
    <div class="text-yellow-500 text-sm mb-4"><x-stars :rating="4.5" /> <span class="text-gray-500">4.5 average ({{ $reviews->count() }} reviews)</span></div>
    @foreach ($reviews as $r)
        <div class="border-b py-3 text-sm">
            <div class="flex justify-between"><strong>{{ $r['user'] }}</strong><span class="text-gray-400">{{ $r['date'] }}</span></div>
            <div class="text-yellow-500"><x-stars :rating="$r['rating']" /></div>
            <p class="text-gray-600">{{ $r['comment'] }}</p>
        </div>
    @endforeach
    <form method="POST" action="{{ route('reviews.store', $product['id']) }}" class="mt-5 space-y-3 text-sm max-w-xl">
        @csrf
        <h3 class="font-medium">Write a review</h3>
        <select name="rating" class="border rounded px-3 py-2">
            @foreach ([5,4,3,2,1] as $n)<option value="{{ $n }}">{{ $n }} star{{ $n > 1 ? 's' : '' }}</option>@endforeach
        </select>
        <textarea name="comment" rows="3" placeholder="Share your experience..." class="w-full border rounded px-3 py-2"></textarea>
        <button class="bg-indigo-600 text-white rounded px-5 py-2">Submit Review</button>
    </form>
</div>
@endsection
