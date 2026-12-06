@extends('layouts.app')
@section('title', 'Sales Reports')
@section('heading', 'Sales Reports')
@section('role', 'Role: Admin')
@section('nav') @include('partials.admin-nav') @endsection
@section('content')
@php
    $monthly = ['Jul' => 3200, 'Aug' => 4100, 'Sep' => 3800, 'Oct' => 5200, 'Nov' => 6900, 'Dec' => 4300];
    $max = max($monthly);
@endphp
<form method="GET" class="flex flex-wrap gap-2 mb-4 text-sm">
    <input type="date" name="from" class="border rounded px-3 py-2"><input type="date" name="to" class="border rounded px-3 py-2">
    <select name="period" class="border rounded px-3 py-2"><option>Monthly</option><option>Weekly</option><option>Daily</option></select>
    <button class="bg-gray-800 text-white rounded px-4 py-2">Generate</button>
    <button type="button" class="border rounded px-4 py-2">Export CSV</button>
</form>
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 mb-6">
    @foreach ([['Revenue', '$27,500'], ['Orders', '865'], ['Avg. order value', '$31.79'], ['New customers', '212']] as [$l, $v])
        <div class="bg-white rounded-xl border shadow-sm p-5"><div class="text-sm text-gray-500">{{ $l }}</div><div class="text-2xl font-bold mt-1">{{ $v }}</div></div>
    @endforeach
</div>
<div class="grid gap-6 lg:grid-cols-3">
    <div class="lg:col-span-2 bg-white rounded-xl border shadow-sm p-5">
        <h2 class="font-semibold mb-4">Revenue by month</h2>
        <div class="flex items-end gap-4 h-56">
            @foreach ($monthly as $m => $v)
                <div class="flex-1 flex flex-col items-center justify-end h-full">
                    <div class="text-xs text-gray-500 mb-1">${{ number_format($v) }}</div>
                    <div class="w-full bg-indigo-500 rounded-t" style="height: {{ round($v / $max * 100) }}%"></div>
                    <div class="text-xs mt-1">{{ $m }}</div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="bg-white rounded-xl border shadow-sm p-5">
        <h2 class="font-semibold mb-3">Top products</h2>
        <ol class="text-sm space-y-2">
            @foreach (collect(\App\Support\DemoData::products())->take(5) as $k => $p)
                <li class="flex justify-between"><span>{{ $k + 1 }}. {{ $p['name'] }}</span><span class="text-gray-500">{{ 120 - $k * 17 }} sold</span></li>
            @endforeach
        </ol>
        <h2 class="font-semibold mt-6 mb-3">Sales by category</h2>
        @foreach ([['Electronics', 45], ['Clothing', 30], ['Books', 15], ['Home & Kitchen', 10]] as [$c, $pct])
            <div class="text-sm mb-2"><div class="flex justify-between"><span>{{ $c }}</span><span>{{ $pct }}%</span></div>
            <div class="h-2 bg-gray-200 rounded"><div class="h-2 bg-indigo-500 rounded" style="width: {{ $pct }}%"></div></div></div>
        @endforeach
    </div>
</div>
@endsection
