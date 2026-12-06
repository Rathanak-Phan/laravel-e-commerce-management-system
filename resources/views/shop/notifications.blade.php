@extends('layouts.shop')
@section('title', 'Notifications')
@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Notifications</h1>
        <form method="POST" action="{{ route('notifications.read') }}">@csrf<button class="text-sm text-indigo-600">Mark all as read</button></form>
    </div>
    @include('partials.notification-list', ['items' => \App\Support\DemoData::notifications()])
</div>
@endsection
