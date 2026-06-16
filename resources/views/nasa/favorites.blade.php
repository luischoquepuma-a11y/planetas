@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold mb-2">⭐ Favoritos</h1>
    <p class="text-gray-400">Imágenes espaciales que has guardado</p>
</div>

@if ($favorites->count() === 0)
    <div class="text-center py-20 text-gray-500">
        <p class="text-5xl mb-4">💫</p>
        <p>No tienes favoritos aún</p>
        <a href="{{ route('nasa.index') }}" class="inline-block mt-4 text-blue-400 hover:text-blue-300 transition">
            Explorar imágenes →
        </a>
    </div>
@else
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
        @foreach ($favorites as $fav)
            <div class="bg-gray-900 rounded-xl overflow-hidden border border-gray-800 card-hover transition-all duration-300">
                <div class="aspect-square overflow-hidden bg-gray-800">
                    <img src="{{ $fav->thumbnail_url ?: $fav->image_url }}"
                         alt="{{ $fav->title }}"
                         class="w-full h-full object-cover hover:scale-105 transition-transform duration-500"
                         loading="lazy"
                         onerror="this.parentElement.innerHTML='<div class=\'flex items-center justify-center h-full text-gray-600 text-4xl\'>🪐</div>'">
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-sm mb-1 truncate">{{ $fav->title }}</h3>
                    <p class="text-xs text-gray-500 mb-3 line-clamp-2">{{ Str::limit($fav->description, 100) }}</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-600">{{ $fav->center ?: 'NASA' }}</span>
                        <form action="{{ route('nasa.favorite.toggle') }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="nasa_id" value="{{ $fav->nasa_id }}">
                            <input type="hidden" name="title" value="{{ $fav->title }}">
                            <input type="hidden" name="description" value="{{ $fav->description }}">
                            <input type="hidden" name="image_url" value="{{ $fav->image_url }}">
                            <button type="submit" class="text-red-500 text-lg transition hover:text-red-400" title="Quitar de favoritos">
                                ❤
                            </button>
                        </form>
                    </div>
                    <a href="{{ $fav->image_url }}" target="_blank"
                       class="mt-2 inline-block text-xs text-blue-400 hover:text-blue-300 transition">
                        Ver original →
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $favorites->links() }}
    </div>
@endif
@endsection
