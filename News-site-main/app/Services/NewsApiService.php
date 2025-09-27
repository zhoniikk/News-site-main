<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class NewsApiService
{
    public function getTopHeadlines($country = 'us')
    {
        $response = Http::get("https://newsapi.org/v2/top-headlines", [
            'country' => $country,
            'apiKey' => env('NEWS_API_KEY'),
        ]);

        return $response->json()['articles'] ?? [];
    }
}
