<!DOCTYPE html>
<html lang="en">
<head>@include('partials.head')</head>
<body class="font-sans bg-gray-50 text-gray-800 min-h-screen flex flex-col">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <header class="sticky top-0 z-30 bg-white/90 backdrop-blur border-b" x-data="{ open: false }">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center gap-4 relative">
            <a href="{{ route('shop.index') }}" class="text-xl font-bold text-brand-600 flex items-center gap-2"><x-icon name="shopping-bag" class="w-6 h-6"/> {{ config('app.name') }}</a>
            <form method="GET" action="{{ route('shop.index') }}" class="hidden md:block flex-1 max-w-md mx-4">
                <input type="text" name="q" placeholder="Search products..." class="w-full bg-gray-100 border-transparent rounded-full px-4 py-2">
            </form>
            <button @click="open = !open" class="md:hidden ml-auto text-2xl"><x-icon name="menu" class="w-6 h-6"/></button>
            <nav :class="open ? 'flex' : 'hidden'" class="md:flex flex-col md:flex-row absolute md:static top-full left-0 right-0 bg-white md:bg-transparent p-4 md:p-0 border-b md:border-0 gap-3 md:gap-5 text-sm font-medium text-gray-600 md:ml-auto items-start md:items-center [&_a:hover]:text-brand-600">
                <a href="{{ route('shop.index') }}">Shop</a>
                <a href="{{ route('orders.index') }}">My Orders</a>
                <a href="{{ route('notifications.index') }}" title="Notifications" class="relative inline-flex items-center gap-1"><x-icon name="bell" class="w-5 h-5"/> <span class="md:hidden">Notifications</span><span class="absolute -top-2 -right-3 min-w-[18px] h-[18px] px-1 rounded-full bg-red-500 text-white text-[11px] font-semibold leading-[18px] text-center ring-2 ring-white">2</span></a>
                <a href="{{ route('wishlist.index') }}" title="Wishlist" class="relative inline-flex items-center gap-1 mr-1"><x-icon name="heart" class="w-5 h-5"/> <span>Wishlist</span><span class="absolute -top-2 -right-3 min-w-[18px] h-[18px] px-1 rounded-full bg-pink-500 text-white text-[11px] font-semibold leading-[18px] text-center ring-2 ring-white">4</span></a>
                <a href="{{ route('cart.index') }}" title="Cart" class="relative inline-flex items-center gap-1 mr-2"><x-icon name="cart" class="w-5 h-5"/> <span>Cart</span><span class="absolute -top-2 -right-3 min-w-[18px] h-[18px] px-1 rounded-full bg-brand-600 text-white text-[11px] font-semibold leading-[18px] text-center ring-2 ring-white">3</span></a>
                @auth
                    <a href="{{ route('account.index') }}" class="inline-flex items-center gap-1"><x-icon name="user" class="w-5 h-5"/>
                        <span>{{ Auth::user()->name }}</span>
                    </a>
                @else
                        {{-- <span>Account</span> --}}
                @endauth

                @guest
                    <a href="{{ route('login') }}" class="px-4 py-1.5 rounded-full bg-brand-600 text-white hover:bg-brand-700 hover:text-white">Login</a>
                @endguest
            </nav>
        </div>
    </header>
    <main class="max-w-6xl mx-auto px-4 py-8 w-full flex-1">@yield('content')</main>
    <footer class="bg-gray-900 text-gray-400 text-sm mt-12">
        <div class="max-w-6xl mx-auto px-4 py-8 grid gap-6 sm:grid-cols-2">
            <div><div class="text-white font-bold text-lg mb-2">{{ config('app.name') }}</div>Quality products, fast delivery.</div>
            <div><div class="text-white font-medium mb-2">Customer</div><a href="{{ route('orders.index') }}" class="block hover:text-white">Track order</a><a href="{{ route('wishlist.index') }}" class="block hover:text-white">Wishlist</a><a href="{{ route('account.index') }}" class="block hover:text-white">My account</a></div>
        </div>
        <div class="border-t border-gray-800 text-center py-4">&copy; {{ date('Y') }} {{ config('app.name') }}</div>
    </footer>
</body>
</html>
