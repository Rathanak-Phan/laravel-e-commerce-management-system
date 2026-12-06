<!DOCTYPE html>
<html lang="en">
<head>@include('partials.head')</head>
<body class="font-sans bg-gray-50 text-gray-800 min-h-screen" x-data="{ open: false }">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <div x-show="open" x-cloak @click="open = false" class="fixed inset-0 bg-black/40 z-30 md:hidden"></div>
    <aside :class="open ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-40 w-64 bg-gray-900 text-gray-300 p-5 transform transition-transform md:translate-x-0">
        <a href="{{ route('shop.index') }}" class="flex items-center gap-2 text-xl font-bold text-white mb-8">
            <span class="w-9 h-9 rounded-lg bg-brand-600 flex items-center justify-center"><x-icon name="shopping-bag" class="w-5 h-5 text-white"/></span>{{ config('app.name') }}
        </a>
        <nav class="space-y-1 text-sm font-medium [&_a]:flex [&_a]:items-center [&_a]:gap-3 [&_a.bg-gray-800]:bg-brand-600 [&_a.bg-gray-800]:text-white">
            @yield('nav')
        </nav>
    </aside>
    <div class="md:pl-64 min-h-screen flex flex-col">
        <header class="sticky top-0 z-20 bg-white/80 backdrop-blur border-b px-4 md:px-8 py-3 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <button @click="open = true" class="md:hidden text-2xl text-gray-600"><x-icon name="menu" class="w-6 h-6"/></button>
                <h1 class="font-semibold text-lg text-gray-900">@yield('heading')</h1>
            </div>
            <div class="flex items-center gap-4 text-sm">
                <span class="hidden sm:inline px-3 py-1 rounded-full bg-brand-50 text-brand-700 font-medium">@yield('role')</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="px-3 py-1.5 rounded-lg border text-gray-600 hover:bg-red-50 hover:text-red-600 hover:border-red-200">Logout</button>
                </form>
            </div>
        </header>
        <main class="p-4 md:p-8 flex-1">@yield('content')</main>
    </div>
</body>
</html>
