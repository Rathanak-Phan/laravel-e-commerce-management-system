<!DOCTYPE html>
<html lang="en">
<head>@include('partials.head')</head>
<body class="font-sans min-h-screen grid lg:grid-cols-2 bg-white">
    <div class="hidden lg:flex flex-col justify-between bg-gradient-to-br from-brand-900 via-brand-700 to-brand-500 text-white p-12">
        <a href="{{ route('shop.index') }}" class="text-2xl font-bold"><span class="inline-flex items-center gap-2"><x-icon name="shopping-bag" class="w-7 h-7"/>{{ config('app.name') }}</span></a>
        <div>
            <h2 class="text-4xl font-bold leading-tight">Everything you need,<br>delivered to your door.</h2>
            <p class="mt-4 text-brand-100 max-w-md">Browse products, track your orders and manage your store from one place.</p>
        </div>
        <div class="text-sm text-brand-100">&copy; {{ date('Y') }} {{ config('app.name') }}</div>
    </div>
    <div class="flex items-center justify-center p-6 bg-gray-50">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">
            <h1 class="text-2xl font-bold text-gray-900 text-center mb-6">@yield('heading')</h1>
            @yield('content')
        </div>
    </div>
</body>
</html>
