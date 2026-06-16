<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galería Espacial - NASA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background: #0a0a1a; }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 12px 24px rgba(59,130,246,0.15); }
        .loading-spinner { border: 3px solid rgba(255,255,255,0.1); border-top-color: #3b82f6; border-radius: 50%; width: 40px; height: 40px; animation: spin 0.8s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }
    </style>
</head>
<body class="min-h-screen text-white">
    <nav class="bg-gray-900/80 backdrop-blur border-b border-gray-800 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
            <a href="{{ route('nasa.index') }}" class="flex items-center gap-2 text-xl font-bold">
                <span>🌌</span> Galería Espacial
            </a>
            <div class="flex items-center gap-4">
                <a href="{{ route('nasa.favorites') }}" class="text-sm text-gray-300 hover:text-white transition">
                    Favoritos
                </a>
            </div>
        </div>
    </nav>
    <main class="max-w-7xl mx-auto px-4 py-6">
        @if (session('success'))
            <div class="mb-4 px-4 py-2 bg-green-900/50 border border-green-700 rounded-lg text-green-300 text-sm">
                {{ session('success') }}
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
