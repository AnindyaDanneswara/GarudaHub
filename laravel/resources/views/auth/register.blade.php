@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow border">
    <h1 class="text-2xl font-bold mb-4">Registrasi Akun Baru</h1>

    @if($errors->any())
        <div class="mb-4 bg-rose-50 text-rose-700 p-3 rounded text-sm">
            <ul class="list-disc pl-4">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Peran (Role)</label>
            <select name="role" required class="w-full border rounded px-3 py-2">
                <option value="developer" {{ old('role') === 'developer' ? 'selected' : '' }}>Developer (Mahasiswa Penawar Proyek)</option>
                <option value="klien" {{ old('role') === 'klien' ? 'selected' : '' }}>Klien (Pemilik Proyek)</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Universitas (Opsional)</label>
            <input type="text" name="university" value="{{ old('university') }}" placeholder="Contoh: Universitas Jember" class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Keahlian / Skills (Opsional)</label>
            <input type="text" name="skills" value="{{ old('skills') }}" placeholder="Contoh: Laravel, React, UI/UX" class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Password</label>
            <input type="password" name="password" required class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required class="w-full border rounded px-3 py-2">
        </div>
        <button type="submit" class="w-full bg-red-700 text-white font-semibold py-2 rounded hover:bg-red-800">
            Daftar Sekarang
        </button>
    </form>
</div>
@endsection