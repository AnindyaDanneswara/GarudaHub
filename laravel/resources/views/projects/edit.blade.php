@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow-sm border">
    <h1 class="text-2xl font-bold mb-4">Edit Proyek</h1>

    @if($errors->any())
        <div class="mb-4 bg-rose-50 text-rose-700 p-3 rounded text-sm">
            <ul class="list-disc pl-4">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('projects.update', $project) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-medium mb-1">Judul Proyek</label>
            <input type="text" name="title" value="{{ old('title', $project->title) }}" required class="w-full border rounded px-3 py-2">
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Kategori</label>
                <select name="category" required class="w-full border rounded px-3 py-2">
                    @foreach(['Web Development', 'Mobile App', 'UI/UX Design', 'Data & AI', 'IoT & Embedded'] as $cat)
                        <option value="{{ $cat }}" {{ old('category', $project->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Status Proyek</label>
                <select name="status" required class="w-full border rounded px-3 py-2">
                    @foreach(['open', 'in_progress', 'completed', 'cancelled'] as $st)
                        <option value="{{ $st }}" {{ old('status', $project->status) === $st ? 'selected' : '' }}>{{ strtoupper($st) }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Budget Maksimal (Rp)</label>
                <input type="number" name="budget" value="{{ old('budget', $project->budget) }}" required min="50000" class="w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Batas Waktu (Deadline)</label>
                <input type="date" name="deadline" value="{{ old('deadline', $project->deadline->format('Y-m-d')) }}" required class="w-full border rounded px-3 py-2">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Deskripsi Kebutuhan Proyek</label>
            <textarea name="description" rows="5" required class="w-full border rounded px-3 py-2">{{ old('description', $project->description) }}</textarea>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-red-700 text-white font-semibold px-5 py-2 rounded hover:bg-red-800">
                Simpan Perubahan
            </button>
            <a href="{{ route('projects.show', $project) }}" class="bg-slate-200 text-slate-700 px-5 py-2 rounded hover:bg-slate-300">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection