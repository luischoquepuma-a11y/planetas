<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Services\NasaService;
use Illuminate\Http\Request;

class NasaController extends Controller
{
    private NasaService $nasaService;

    public function __construct(NasaService $nasaService)
    {
        $this->nasaService = $nasaService;
    }

    public function index(Request $request)
    {
        $query = $request->input('q', 'planet');
        $page = max(1, (int) $request->input('page', 1));

        $result = $this->nasaService->search($query, $page);

        return view('nasa.index', [
            'items' => $result['items'],
            'total' => $result['total'],
            'query' => $query,
            'page' => $page,
        ]);
    }

    public function planet(Request $request, string $planet)
    {
        $page = max(1, (int) $request->input('page', 1));
        $result = $this->nasaService->searchByPlanet($planet, $page);

        return view('nasa.index', [
            'items' => $result['items'],
            'total' => $result['total'],
            'query' => "planet $planet",
            'page' => $page,
            'planet' => $planet,
        ]);
    }

    public function toggleFavorite(Request $request)
    {
        $data = $request->validate([
            'nasa_id' => 'required|string',
            'title' => 'required|string',
            'description' => 'nullable|string',
            'image_url' => 'required|string',
            'thumbnail_url' => 'nullable|string',
            'media_type' => 'nullable|string',
            'center' => 'nullable|string',
            'date_created' => 'nullable|string',
            'keywords' => 'nullable|string',
        ]);

        $favorite = Favorite::where('nasa_id', $data['nasa_id'])->first();

        if ($favorite) {
            $favorite->delete();
            return back()->with('success', 'Eliminado de favoritos');
        }

        Favorite::create($data);
        return back()->with('success', 'Agregado a favoritos');
    }

    public function favorites()
    {
        $favorites = Favorite::latest()->paginate(20);
        return view('nasa.favorites', compact('favorites'));
    }
}
