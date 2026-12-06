@extends('layouts.guest')
@section('title', 'Forgot Password')
@section('heading', 'Forgot Password')
@section('content')
<p class="text-sm text-gray-600 mb-4">Enter your email and we'll send you a password reset link.</p>
<form method="POST" action="{{ route('password.email') }}" class="space-y-4">
    @csrf
    <input type="email" name="email" placeholder="Email" required class="w-full border rounded px-3 py-2">
    <button class="w-full bg-indigo-600 text-white rounded py-2">Send Reset Link</button>
</form>
<p class="text-sm text-center mt-4"><a href="{{ route('login') }}" class="text-indigo-600">Back to login</a></p>
@endsection
