@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow-sm border">
    <h1 class="text-2xl font-bold mb-4">Pasang Proyek Baru</h1>

    @if($errors->any())
        <div class="mb-4 bg-rose-50 text-rose-700 p-3 rounded text-sm">
            <ul class="list-disc pl-4">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('projects.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Judul Proyek</label>
            <input type="text" name="title" value="{{ old('title') }}" required class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Kategori</label>
            <select name="category" required class="w-full border rounded px-3 py-2">
                <option value="Web Development">Web Development</option>
                <option value="Mobile App">Mobile App</option>
                <option value="UI/UX Design">UI/UX Design</option>
                <option value="Data & AI">Data & AI</option>
                <option value="IoT & Embedded">IoT & Embedded</option>
            </select>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Budget Maksimal (Rp)</label>
                <input type="number" name="budget" value="{{ old('budget') }}" required min="50000" class="w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Batas Waktu (Deadline)</label>
                <input type="date" name="deadline" value="{{ old('deadline') }}" required class="w-full border rounded px-3 py-2">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Deskripsi Kebutuhan Proyek</label>
            <textarea name="description" rows="5" required class="w-full border rounded px-3 py-2">{{ old('description') }}</textarea>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-red-700 text-white font-semibold px-5 py-2 rounded hover:bg-red-800">
                Publikasikan Proyek
            </button>
            <a href="{{ route('projects.index') }}" class="bg-slate-200 text-slate-700 px-5 py-2 rounded hover:bg-slate-300">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection