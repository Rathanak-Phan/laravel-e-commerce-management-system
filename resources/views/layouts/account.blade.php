@extends('layouts.shop')
@section('content')
@php
    $links = [
        ['Overview', route('account.index'), 'account.index', 'home'],
        ['Addresses', route('account.addresses'), 'account.addresses', 'map-pin'],
        ['Profile & Security', route('profile.edit'), 'profile.*', 'user'],
    ];
@endphp
<div class="grid gap-6 md:grid-cols-4">
    <aside class="md:col-span-1">
        <div class="bg-white rounded-xl border p-5 text-center mb-4">
            <div class="w-16 h-16 mx-auto rounded-full bg-brand-600 text-white text-2xl font-bold flex items-center justify-center">D</div>
            <div class="font-semibold mt-3">Demo User</div>
            <div class="text-xs text-gray-500">user@example.com</div>
        </div>
        <nav class="bg-white rounded-xl border p-2 text-sm font-medium">
            @foreach ($links as [$label, $url, $pattern, $icon])
                <a href="{{ $url }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs($pattern) ? 'bg-brand-50 text-brand-700' : 'text-gray-600 hover:bg-gray-50' }}">
                    <x-icon :name="$icon" />{{ $label }}
                </a>
            @endforeach
            <form method="POST" action="{{ route('logout') }}" class="border-t mt-2 pt-2">
                @csrf
                <button class="w-full text-left flex items-center gap-3 px-3 py-2 rounded-lg text-red-600 hover:bg-red-50"><x-icon name="logout" class="w-5 h-5"/>Logout</button>
            </form>
        </nav>
    </aside>
    <section class="md:col-span-3">@yield('account')</section>
</div>
@endsection
