@extends('layouts.app')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold">Bursa Lelang Proyek IT</h1>
        <p class="text-sm text-slate-600">Temukan proyek IT dari klien atau ajukan penawaran terbaikmu.</p>
    </div>

    <form action="{{ route('projects.index') }}" method="GET" class="flex flex-wrap gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul / kategori..." class="border rounded px-3 py-1.5 text-sm bg-white">
        <select name="status" class="border rounded px-3 py-1.5 text-sm bg-white">
            <option value="">Semua Status</option>
            <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Open</option>
            <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
            <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
        </select>
        <button type="submit" class="bg-slate-800 text-white px-4 py-1.5 rounded text-sm hover:bg-slate-900">Filter</button>
    </form>
</div>

<div class="grid md:grid-cols-2 gap-5">
    @forelse($projects as $project)
        <div class="bg-white p-5 rounded-lg shadow-sm border hover:border-red-300 transition flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-start gap-2 mb-2">
                    <span class="text-xs font-semibold px-2.5 py-0.5 rounded bg-slate-100 text-slate-700">
                        {{ $project->category }}
                    </span>
                    <span class="text-xs font-semibold px-2.5 py-0.5 rounded uppercase
                        {{ $project->status === 'open' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                        {{ str_replace('_', ' ', $project->status) }}
                    </span>
                </div>

                <h2 class="text-lg font-bold mb-1">
                    <a href="{{ route('projects.show', $project) }}" class="hover:text-red-700">
                        {{ $project->title }}
                    </a>
                </h2>
                <p class="text-xs text-slate-500 mb-3">
                    Klien: <strong>{{ $project->client->name }}</strong> &bull; Deadline: {{ $project->deadline->format('d M Y') }}
                </p>
                <p class="text-sm text-slate-600 line-clamp-2 mb-4">
                    {{ $project->description }}
                </p>
            </div>

            <div class="pt-3 border-t flex justify-between items-center text-sm">
                <div>
                    <span class="text-slate-500 text-xs block">Budget Maksimal</span>
                    <span class="font-bold text-red-700">Rp {{ number_format($project->budget, 0, ',', '.') }}</span>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-xs text-slate-500">{{ $project->bids->count() }} Penawaran</span>
                    <a href="{{ route('projects.show', $project) }}" class="bg-red-700 text-white px-3 py-1.5 rounded text-xs font-semibold hover:bg-red-800">
                        Detail & Bid
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-2 bg-white p-8 rounded-lg border text-center text-slate-500">
            Belum ada proyek yang tersedia.
        </div>
    @endforelse
</div>
@endsection