<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garuda-Hub — Lelang Proyek IT Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">
    <nav class="bg-red-700 text-white shadow-md">
        <div class="max-w-6xl mx-auto px-4 py-3 flex justify-between items-center">
            <a href="{{ route('projects.index') }}" class="font-bold text-xl tracking-tight flex items-center gap-2">
                <span>🦅 Garuda-Hub</span>
            </a>

            <div class="flex items-center gap-4 text-sm">
                <a href="{{ route('projects.index') }}" class="hover:underline">Daftar Proyek</a>

                @auth
                    @if(in_array(auth()->user()->role, ['klien', 'admin']))
                        <a href="{{ route('projects.create') }}" class="bg-white text-red-700 font-semibold px-3 py-1.5 rounded hover:bg-red-50">
                            + Pasang Proyek
                        </a>
                    @endif

                    <span class="hidden sm:inline text-red-100">
                        {{ auth()->user()->name }} ({{ strtoupper(auth()->user()->role) }})
                    </span>

                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-red-900 px-3 py-1.5 rounded hover:bg-red-950">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:underline">Login</a>
                    <a href="{{ route('register') }}" class="bg-white text-red-700 font-semibold px-3 py-1.5 rounded hover:bg-red-50">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-6xl w-full mx-auto px-4 py-8 flex-1">
        @if(session('success'))
            <div class="mb-6 bg-emerald-100 border border-emerald-400 text-emerald-800 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-rose-100 border border-rose-400 text-rose-800 px-4 py-3 rounded">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-slate-800 text-slate-400 text-center text-xs py-4">
        Garuda-Hub Laravel MVC Refactoring &copy; {{ date('Y') }}
    </footer>
</body>
</html>