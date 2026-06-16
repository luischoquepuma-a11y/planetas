@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold mb-2">Explorador Espacial</h1>
    <p class="text-gray-400 mb-6">Busca imágenes de planetas y el espacio desde la API de NASA</p>

    <form action="{{ route('nasa.index') }}" method="GET" class="flex gap-2">
        <input type="text" name="q" value="{{ request('q', 'planet') }}"
               placeholder="Buscar planetas, estrellas, galaxias..."
               class="flex-1 bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-white placeholder-gray-500 focus:outline-none focus:border-blue-500 transition">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 px-6 py-2.5 rounded-lg font-medium transition">
            Buscar
        </button>
    </form>

    <div class="flex gap-2 mt-3 flex-wrap">
        @foreach (['Mercurio', 'Venus', 'Tierra', 'Marte', 'Júpiter', 'Saturno', 'Urano', 'Neptuno', 'Sol', 'Luna'] as $planet)
            <a href="{{ route('nasa.planet', $planet) }}"
               class="px-3 py-1 text-xs rounded-full border border-gray-700 text-gray-300 hover:bg-gray-700 transition capitalize
                      {{ ($planet === ($planetName ?? '')) ? 'bg-blue-600 border-blue-600 text-white' : '' }}">
                {{ $planet }}
            </a>
        @endforeach
    </div>
</div>

@if (count($items) === 0)
    <div class="text-center py-20 text-gray-500">
        <p class="text-5xl mb-4">🔭</p>
        <p>No se encontraron resultados para "{{ $query }}"</p>
    </div>
@else
    <div class="mb-2 text-sm text-gray-400">
        {{ number_format($total) }} resultados para "{{ $query }}"
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
        @foreach ($items as $item)
            <div class="bg-gray-900 rounded-xl overflow-hidden border border-gray-800 card-hover transition-all duration-300">
                <div class="aspect-square overflow-hidden bg-gray-800">
                    <img src="{{ $item['thumbnail_url'] ?: $item['image_url'] }}"
                         alt="{{ $item['title'] }}"
                         class="w-full h-full object-cover hover:scale-105 transition-transform duration-500"
                         loading="lazy"
                         onerror="this.parentElement.innerHTML='<div class=\'flex items-center justify-center h-full text-gray-600 text-4xl\'>🪐</div>'">
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-sm mb-1 truncate">{{ $item['title'] }}</h3>
                    <p class="text-xs text-gray-500 mb-3 line-clamp-2">{{ Str::limit($item['description'], 100) }}</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-600">{{ $item['center'] ?: 'NASA' }}</span>
                        <form action="{{ route('nasa.favorite.toggle') }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="nasa_id" value="{{ $item['nasa_id'] }}">
                            <input type="hidden" name="title" value="{{ $item['title'] }}">
                            <input type="hidden" name="description" value="{{ $item['description'] }}">
                            <input type="hidden" name="image_url" value="{{ $item['image_url'] }}">
                            <input type="hidden" name="thumbnail_url" value="{{ $item['thumbnail_url'] }}">
                            <input type="hidden" name="media_type" value="{{ $item['media_type'] }}">
                            <input type="hidden" name="center" value="{{ $item['center'] }}">
                            <input type="hidden" name="date_created" value="{{ $item['date_created'] }}">
                            <input type="hidden" name="keywords" value="{{ is_array($item['keywords']) ? implode(',', $item['keywords']) : $item['keywords'] }}">
                            <button type="submit" class="text-red-400 hover:text-red-300 text-lg transition" title="Favorito">
                                ♡
                            </button>
                        </form>
                    </div>
                    <a href="{{ $item['image_url'] }}" target="_blank"
                       class="mt-2 inline-block text-xs text-blue-400 hover:text-blue-300 transition">
                        Ver original →
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-8 flex justify-center gap-2">
        @if ($page > 1)
            <a href="{{ route('nasa.index', ['q' => $query, 'page' => $page - 1]) }}"
               class="px-4 py-2 bg-gray-800 rounded-lg hover:bg-gray-700 transition text-sm">
                ← Anterior
            </a>
        @endif
        @if ($total > $page * 20)
            <a href="{{ route('nasa.index', ['q' => $query, 'page' => $page + 1]) }}"
               class="px-4 py-2 bg-blue-600 rounded-lg hover:bg-blue-700 transition text-sm">
                Siguiente →
            </a>
        @endif
    </div>
@endif
@endsection
