<?php
protected function schedule(Schedule $schedule)
{
    $schedule->call(function () {
        app(\App\Http\Controllers\NewsController::class)->updateNews(
            app(\App\Services\NewsApiService::class),
            app(\App\Services\FirebaseService::class)
        );
    })->hourly(); // каждый час обновлять
}
