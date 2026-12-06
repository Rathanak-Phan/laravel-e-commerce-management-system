@extends('layouts.shop')
@section('title', 'Shop')
@section('content')
<section class="rounded-2xl bg-gradient-to-r from-brand-600 to-purple-600 text-white p-8 md:p-12 mb-8 flex flex-col md:flex-row items-center justify-between gap-6">
    <div>
        <span class="text-xs uppercase tracking-widest text-brand-100">Limited offer</span>
        <h1 class="text-3xl md:text-4xl font-bold mt-2">Get 10% off your first order</h1>
        <p class="text-brand-100 mt-2">Use code <span class="font-mono bg-white/20 px-2 py-0.5 rounded">WELCOME10</span> at checkout.</p>
    </div>
    <a href="#products" class="bg-white text-brand-700 font-semibold rounded-full px-6 py-3 hover:shadow-lg">Shop now</a>
</section>
<div id="products" class="flex gap-2 overflow-x-auto mb-6 text-sm">
    <a href="{{ route('shop.index') }}" class="px-4 py-1.5 rounded-full bg-brand-600 text-white whitespace-nowrap">All</a>
    @foreach (\App\Support\DemoData::categories() as $c)
        <a href="{{ route('shop.index', ['category' => $c['slug']]) }}" class="px-4 py-1.5 rounded-full bg-white border text-gray-600 hover:border-brand-500 hover:text-brand-600 whitespace-nowrap">{{ $c['name'] }}</a>
    @endforeach
</div>
<div class="flex flex-col md:flex-row gap-6">
    <aside class="md:w-64 bg-white rounded-xl border p-5 h-fit md:sticky md:top-24">
        <form method="GET" class="space-y-4 text-sm">
            <div>
                <label class="block mb-1 font-medium">Search</label>
                <input type="text" name="q" placeholder="Product name..." class="w-full border rounded px-3 py-2">
            </div>
            <div>
                <div class="mb-1 font-medium">Category</div>
                @foreach (\App\Support\DemoData::categories() as $c)
                    <label class="flex items-center gap-2"><input type="checkbox" name="categories[]" value="{{ $c['slug'] }}"> {{ $c['name'] }}</label>
                @endforeach
            </div>
            <div>
                <div class="mb-1 font-medium">Minimum rating</div>
                <select name="rating" class="w-full border rounded px-3 py-2 mb-4"><option value="">Any</option><option>4 stars & up</option><option>3 stars & up</option><option>2 stars & up</option></select>
                <div class="mb-1 font-medium">Price range</div>
                <div class="flex gap-2">
                    <input type="number" name="min" placeholder="Min" class="w-full border rounded px-2 py-1">
                    <input type="number" name="max" placeholder="Max" class="w-full border rounded px-2 py-1">
                </div>
            </div>
            <div>
                <label class="block mb-1 font-medium">Sort by</label>
                <select name="sort" class="w-full border rounded px-3 py-2">
                    <option>Newest</option><option>Price: low to high</option><option>Price: high to low</option><option>Name A–Z</option>
                </select>
            </div>
            <button class="w-full bg-indigo-600 text-white rounded py-2">Apply</button>
            <a href="{{ route('shop.index') }}" class="block text-center text-gray-500">Reset</a>
        </form>
    </aside>
    <section class="flex-1">
        <div class="text-sm text-gray-500 mb-3">Showing {{ count(\App\Support\DemoData::products()) }} products</div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach (\App\Support\DemoData::products() as $p)
                <div class="group bg-white rounded-xl border overflow-hidden hover:shadow-xl hover:-translate-y-1 transition">
                    <a href="{{ route('shop.show', $p['id']) }}" class="block overflow-hidden">
                        <img src="{{ $p['image'] }}" class="w-full h-48 object-cover group-hover:scale-105 transition duration-300" alt="{{ $p['name'] }}">
                    </a>
                    <div class="p-4">
                        <div class="text-xs text-gray-500">{{ $p['category'] }}</div>
                        <a href="{{ route('shop.show', $p['id']) }}" class="font-semibold">{{ $p['name'] }}</a>
                        <div class="text-yellow-500 text-xs mt-1"><x-stars :rating="4" size="w-3.5 h-3.5" /> <span class="text-gray-400">(4.0)</span></div>
                        <div class="text-indigo-600 font-bold mt-1">${{ number_format($p['price'], 2) }}</div>
                        <div class="flex gap-2 mt-3">
                            <form method="POST" action="{{ route('cart.store', $p['id']) }}" class="flex-1">
                                @csrf
                                <button class="w-full bg-indigo-600 text-white rounded py-1.5 text-sm">Add to Cart</button>
                            </form>
                            <form method="POST" action="{{ route('wishlist.store', $p['id']) }}">
                                @csrf
                                <button class="border border-pink-500 text-pink-600 rounded px-3 py-1.5 text-sm" title="Add to wishlist"><x-icon name="heart" class="w-5 h-5"/></button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="flex justify-center gap-2 mt-8 text-sm">
            <span class="px-3 py-1 border rounded bg-white">Prev</span>
            <span class="px-3 py-1 border rounded bg-indigo-600 text-white">1</span>
            <span class="px-3 py-1 border rounded bg-white">2</span>
            <span class="px-3 py-1 border rounded bg-white">Next</span>
        </div>
    </section>
</div>
@endsection
