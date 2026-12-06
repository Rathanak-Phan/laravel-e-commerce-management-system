@extends('layouts.shop')
@section('title', 'Wishlist')
@section('content')
<h1 class="text-2xl font-bold mb-4">My Wishlist</h1>
@php $items = collect(\App\Support\DemoData::products())->take(4); @endphp
@if ($items->isEmpty())
    <div class="bg-white rounded-xl border shadow-sm p-10 text-center text-gray-500">
        Your wishlist is empty. <a href="{{ route('shop.index') }}" class="text-indigo-600">Browse products</a>
    </div>
@else
<div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
    @foreach ($items as $p)
        <div class="bg-white rounded-xl border shadow-sm overflow-hidden">
            <a href="{{ route('shop.show', $p['id']) }}"><img src="{{ $p['image'] }}" class="w-full h-40 object-cover" alt="{{ $p['name'] }}"></a>
            <div class="p-4 space-y-2">
                <div class="text-xs text-gray-500">{{ $p['category'] }}</div>
                <div class="font-semibold">{{ $p['name'] }}</div>
                <div class="text-indigo-600 font-bold">${{ number_format($p['price'], 2) }}</div>
                <form method="POST" action="{{ route('cart.store', $p['id']) }}">
                    @csrf
                    <button class="w-full bg-indigo-600 text-white rounded py-1.5 text-sm">Add to Cart</button>
                </form>
                <form method="POST" action="{{ route('wishlist.destroy', $p['id']) }}">
                    @csrf @method('DELETE')
                    <button class="w-full text-red-600 text-xs">Remove</button>
                </form>
            </div>
        </div>
    @endforeach
</div>
@endif
@endsection
