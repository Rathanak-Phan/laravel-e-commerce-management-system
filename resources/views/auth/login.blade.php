@extends('layouts.guest')
@section('title', 'Login')
@section('heading', 'Login')
@section('content')
<form method="POST" action="{{ route('login') }}" class="space-y-4">
    @csrf
    <div>
        <label class="block text-sm mb-1">Email</label>
        <input type="email" name="email" required class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm mb-1">Password</label>
        <input type="password" name="password" required class="w-full border rounded px-3 py-2">
    </div>
    <div class="flex justify-between text-sm">
        <label class="flex items-center gap-2"><input type="checkbox" name="remember"> Remember me</label>
        <a href="{{ route('password.request') }}" class="text-indigo-600">Forgot password?</a>
    </div>
    <button class="w-full bg-indigo-600 text-white rounded py-2 hover:bg-indigo-700">Login</button>
</form>
<p class="text-xs text-gray-400 text-center mt-4">Demo: emails starting with "admin" open the Admin dashboard; others go to the shop.</p>
<p class="text-sm text-center mt-2">No account? <a href="{{ route('register') }}" class="text-indigo-600">Register</a></p>
@endsection
