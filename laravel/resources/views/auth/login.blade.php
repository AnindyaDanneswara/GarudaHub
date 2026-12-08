@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow border">
    <h1 class="text-2xl font-bold mb-4">Masuk ke Garuda-Hub</h1>

    @if($errors->any())
        <div class="mb-4 bg-rose-50 text-rose-700 p-3 rounded text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Password</label>
            <input type="password" name="password" required class="w-full border rounded px-3 py-2">
        </div>
        <button type="submit" class="w-full bg-red-700 text-white font-semibold py-2 rounded hover:bg-red-800">
            Login
        </button>
    </form>

    <div class="mt-5 p-3 bg-slate-100 rounded text-xs text-slate-600 space-y-1">
        <p class="font-semibold">Akun Uji (Password: <code>password</code>):</p>
        <p>• Klien: <code>klien@garudahub.id</code></p>
        <p>• Developer: <code>dev1@garudahub.id</code></p>
        <p>• Admin: <code>admin@garudahub.id</code></p>
    </div>
</div>
@endsection