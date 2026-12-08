@extends('layouts.app')

@section('content')
<div class="mb-4">
    <a href="{{ route('projects.index') }}" class="text-sm text-red-700 hover:underline">&larr; Kembali ke Daftar Proyek</a>
</div>

<div class="bg-white p-6 rounded-lg shadow-sm border mb-6">
    <div class="flex flex-col sm:flex-row justify-between items-start gap-4 mb-4">
        <div>
            <span class="text-xs font-semibold px-2.5 py-0.5 rounded bg-slate-100 text-slate-700">{{ $project->category }}</span>
            <h1 class="text-2xl font-bold mt-2">{{ $project->title }}</h1>
            <p class="text-sm text-slate-500 mt-1">
                Diposting oleh <strong>{{ $project->client->name }}</strong> &bull; Deadline: {{ $project->deadline->format('d M Y') }}
            </p>
        </div>

        <div class="text-left sm:text-right">
            <span class="text-xs uppercase font-bold px-3 py-1 rounded {{ $project->status === 'open' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                {{ str_replace('_', ' ', $project->status) }}
            </span>
            <p class="text-xl font-bold text-red-700 mt-2">Rp {{ number_format($project->budget, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="prose max-w-none text-slate-700 text-sm whitespace-pre-line border-t pt-4">
        {{ $project->description }}
    </div>

    @auth
        @if(auth()->id() === $project->client_id || auth()->user()->role === 'admin')
            <div class="mt-6 pt-4 border-t flex gap-2">
                <a href="{{ route('projects.edit', $project) }}" class="bg-amber-500 text-white px-4 py-1.5 rounded text-sm font-semibold hover:bg-amber-600">
                    Edit Proyek
                </a>
                <form action="{{ route('projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus proyek ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-rose-600 text-white px-4 py-1.5 rounded text-sm font-semibold hover:bg-rose-700">
                        Hapus Proyek
                    </button>
                </form>
            </div>
        @endif
    @endauth
</div>

{{-- Form Ajukan Bid khusus Developer --}}
@auth
    @if(auth()->user()->role === 'developer' && $project->status === 'open')
        <div class="bg-white p-6 rounded-lg shadow-sm border mb-6">
            <h2 class="text-lg font-bold mb-3">Ajukan Penawaran (Bid)</h2>

            @if($errors->any())
                <div class="mb-3 bg-rose-50 text-rose-700 p-3 rounded text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('bids.store', $project) }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Nominal Penawaran (Rp)</label>
                        <input type="number" name="amount" value="{{ old('amount') }}" required min="10000" class="w-full border rounded px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Estimasi Pengerjaan (Hari)</label>
                        <input type="number" name="estimated_days" value="{{ old('estimated_days') }}" required min="1" class="w-full border rounded px-3 py-2">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Proposal Singkat / Portofolio</label>
                    <textarea name="proposal" rows="3" required class="w-full border rounded px-3 py-2" placeholder="Jelaskan rencana teknis dan pengalaman Anda...">{{ old('proposal') }}</textarea>
                </div>
                <button type="submit" class="bg-red-700 text-white font-semibold px-5 py-2 rounded hover:bg-red-800">
                    Kirim Penawaran
                </button>
            </form>
        </div>
    @endif
@endauth

{{-- Daftar Penawaran Masuk --}}
<div class="bg-white p-6 rounded-lg shadow-sm border">
    <h2 class="text-lg font-bold mb-4">Daftar Penawaran Masuk ({{ $project->bids->count() }})</h2>

    <div class="space-y-4">
        @forelse($project->bids as $bid)
            <div class="p-4 rounded border {{ $bid->status === 'accepted' ? 'border-emerald-500 bg-emerald-50/40' : 'border-slate-200' }}">
                <div class="flex flex-col sm:flex-row justify-between items-start gap-2">
                    <div>
                        <h3 class="font-bold text-base">
                            {{ $bid->developer->name }}
                            @if($bid->developer->university)
                                <span class="text-xs font-normal text-slate-500">({{ $bid->developer->university }})</span>
                            @endif
                        </h3>
                        @if($bid->developer->skills)
                            <p class="text-xs text-slate-500">Skills: {{ $bid->developer->skills }}</p>
                        @endif
                    </div>

                    <div class="sm:text-right">
                        <span class="font-bold text-red-700">Rp {{ number_format($bid->amount, 0, ',', '.') }}</span>
                        <span class="text-xs text-slate-500 block">Estimasi: {{ $bid->estimated_days }} hari</span>
                    </div>
                </div>

                <p class="text-sm text-slate-700 mt-3">{{ $bid->proposal }}</p>

                <div class="mt-3 pt-3 border-t flex justify-between items-center">
                    <span class="text-xs font-bold uppercase px-2.5 py-0.5 rounded
                        {{ $bid->status === 'accepted' ? 'bg-emerald-200 text-emerald-900' : ($bid->status === 'rejected' ? 'bg-rose-100 text-rose-800' : 'bg-slate-200 text-slate-700') }}">
                        Status: {{ $bid->status }}
                    </span>

                    <div class="flex gap-2">
                        @auth
                            {{-- Tombol Pilih Pemenang untuk Klien Pemilik Proyek --}}
                            @if((auth()->id() === $project->client_id || auth()->user()->role === 'admin') && $project->status === 'open' && $bid->status === 'pending')
                                <form action="{{ route('bids.accept', $bid) }}" method="POST" onsubmit="return confirm('Pilih developer ini sebagai pemenang proyek?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="bg-emerald-600 text-white text-xs font-semibold px-3 py-1.5 rounded hover:bg-emerald-700">
                                        Pilih Pemenang
                                    </button>
                                </form>
                            @endif

                            {{-- Tombol Batalkan Bid untuk Developer Pengirim --}}
                            @if(auth()->id() === $bid->developer_id && $bid->status === 'pending')
                                <form action="{{ route('bids.destroy', $bid) }}" method="POST" onsubmit="return confirm('Batalkan penawaran Anda?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-rose-600 text-white text-xs font-semibold px-3 py-1.5 rounded hover:bg-rose-700">
                                        Batalkan Bid
                                    </button>
                                </form>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        @empty
            <p class="text-sm text-slate-500">Belum ada developer yang mengajukan penawaran pada proyek ini.</p>
        @endforelse
    </div>
</div>
@endsection