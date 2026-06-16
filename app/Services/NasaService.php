<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NasaService
{
    private string $baseUrl = 'https://images-api.nasa.gov';

    public function search(string $query, int $page = 1, int $pageSize = 20): array
    {
        $response = Http::withOptions(['verify' => false])->get("{$this->baseUrl}/search", [
            'q' => $query,
            'media_type' => 'image',
            'page' => $page,
            'page_size' => min($pageSize, 100),
        ]);

        if ($response->failed()) {
            Log::error('NASA API error: ' . $response->body());
            return ['items' => [], 'total' => 0];
        }

        $data = $response->json();

        return [
            'items' => $this->formatItems($data['collection']['items'] ?? []),
            'total' => $data['collection']['metadata']['total_hits'] ?? 0,
        ];
    }

    public function searchByPlanet(string $planet, int $page = 1, int $pageSize = 20): array
    {
        return $this->search("planet $planet", $page, $pageSize);
    }

    private function formatItems(array $items): array
    {
        return array_map(function ($item) {
            $data = $item['data'][0] ?? [];
            $links = $item['links'] ?? [];

            return [
                'nasa_id' => $data['nasa_id'] ?? '',
                'title' => $data['title'] ?? 'Sin título',
                'description' => $data['description'] ?? '',
                'image_url' => $this->getImageUrl($links),
                'thumbnail_url' => $this->getThumbnailUrl($links),
                'media_type' => $data['media_type'] ?? 'image',
                'center' => $data['center'] ?? '',
                'date_created' => $data['date_created'] ?? '',
                'keywords' => $data['keywords'] ?? [],
                'photographer' => $data['photographer'] ?? '',
            ];
        }, $items);
    }

    private function getImageUrl(array $links): string
    {
        foreach ($links as $link) {
            if (($link['rel'] ?? '') === 'captions') continue;
            if (str_contains($link['href'] ?? '', '~orig')) {
                return $link['href'];
            }
        }
        return $links[0]['href'] ?? '';
    }

    private function getThumbnailUrl(array $links): string
    {
        foreach ($links as $link) {
            $href = $link['href'] ?? '';
            if (str_contains($href, '~thumb') || str_contains($href, '~small')) {
                return $href;
            }
        }
        return $links[0]['href'] ?? '';
    }

    public function getAsset(string $nasaId): array
    {
        $response = Http::withOptions(['verify' => false])->get("{$this->baseUrl}/asset/{$nasaId}");

        if ($response->failed()) {
            return [];
        }

        return $response->json();
    }
}
