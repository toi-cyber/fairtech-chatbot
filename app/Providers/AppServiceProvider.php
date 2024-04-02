<?php

namespace App\Providers;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View;
use Illuminate\Support\Facades\Event;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        JsonResource::withoutWrapping();

        // 这个事件监听器替换资源 URL
        // Event::listen(View::class, function (View $event) {
        //     $content = $event->getContents();

        //     $assetUrl = env('VITE_ASSET_URL', '');

        //     if ($assetUrl !== '') {
        //         $pattern = '#http://ailawyer\.hokuto\.io/build/assets/#';
        //         $replacement = rtrim($assetUrl, '/') . '/';
        //         $content = preg_replace($pattern, $replacement, $content);

        //         $event->setContent($content);
        //     }
        // });

        // DB::listen(
        //     function ($query) {
        //         \LogService::outDebugLog(
        //             'DB処理が実行されました。',
        //             [
        //                 'SQL文'  => $query->sql,
        //                 'パラメータ' => $query->bindings,
        //                 '実行時間'  => $query->time,
        //                 '接続名'   => $query->connectionName,
        //                 '接続DB'  => $query->connection->getDatabaseName(),
        //             ],
        //             false
        //         );
        //     }
        // );
    }
}
