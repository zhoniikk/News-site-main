<?php

namespace App\Http\Controllers;

use App\Services\FirebaseService;
use App\Services\NewsApiService;

class NewsController extends Controller
{
    public function updateNews(NewsApiService $newsApi, FirebaseService $firebase)
    {
        $articles = $newsApi->getTopHeadlines('us');

        $db = $firebase->getDatabase();
        foreach ($articles as $article) {
            $db->getReference('news')->push([
                'title' => $article['title'],
                'description' => $article['description'],
                'url' => $article['url'],
                'publishedAt' => $article['publishedAt'],
            ]);
        }

        return "Новости обновлены!";
    }
}
