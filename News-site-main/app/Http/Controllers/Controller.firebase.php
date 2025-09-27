<?php

namespace App\Http\Controllers;

use App\Services\FirebaseService;

class NewsController extends Controller
{
    public function test(FirebaseService $firebase)
    {
        $db = $firebase->getDatabase();
        $db->getReference('news')->push([
            'title' => 'Тестовая новость',
            'date' => now()->toDateTimeString()
        ]);

        return "Новость добавлена!";
    }
}
