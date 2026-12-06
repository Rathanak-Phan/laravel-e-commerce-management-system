@extends('layouts.app')
@section('title', 'Notifications')
@section('heading', 'Notifications')
@section('role', 'Role: Admin')
@section('nav') @include('partials.admin-nav') @endsection
@section('content')
<div class="max-w-2xl">
    <form method="POST" action="{{ route('admin.notifications.read') }}" class="mb-4 text-right">@csrf<button class="text-sm text-indigo-600">Mark all as read</button></form>
    @include('partials.notification-list', ['items' => \App\Support\DemoData::adminNotifications()])
</div>
@endsection
