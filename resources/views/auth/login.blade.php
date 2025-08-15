@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded-xl shadow">
    <h1 class="text-2xl font-bold text-center text-green-700 mb-4">🔐 Login</h1>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block font-semibold">Email</label>
            <input type="email" name="email" class="w-full p-2 border rounded" required autofocus>
        </div>
        <div>
            <label class="block font-semibold">Password</label>
            <input type="password" name="password" class="w-full p-2 border rounded" required>
        </div>
        @if ($errors->any())
            <div class="text-red-600 text-sm">{{ $errors->first() }}</div>
        @endif
        <button class="w-full bg-green-700 text-white px-4 py-2 rounded hover:bg-green-800">Login</button>
    </form>
</div>
@endsection
