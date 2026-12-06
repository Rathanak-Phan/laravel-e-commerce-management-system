@extends('layouts.guest')
@section('title', 'Register')
@section('heading', 'Create Account')
@section('content')
<form method="POST" action="{{ route('register') }}" class="space-y-4">
    @csrf
    <div>
        <label class="block text-sm mb-1">Name</label>
        <input type="text" name="name" required class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm mb-1">Email</label>
        <input type="email" name="email" required class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm mb-1">Password</label>
        <input type="password" name="password" required class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm mb-1">Confirm Password</label>
        <input type="password" name="password_confirmation" required class="w-full border rounded px-3 py-2">
    </div>
    <button type="submit" class="w-full bg-indigo-600 text-white rounded py-2 hover:bg-indigo-700">Register</button>
</form>
<p class="text-sm text-center mt-4">Already registered? <a href="{{ route('login') }}" class="text-indigo-600">Login</a></p>
@endsection
