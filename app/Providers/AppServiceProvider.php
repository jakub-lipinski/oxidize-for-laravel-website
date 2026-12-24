<?php

namespace App\Providers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\View\View as ViewInstance;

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
        View::composer(['components.landing.nav', 'components.landing.menu'], function (ViewInstance $view): void {
            $view->with('githubStars', $this->githubStars());
        });
    }

    /**
     * The repository's star count, fresh for an hour and served stale for a day while it refreshes
     * after the response. A failed refresh keeps the last known count; false means none is known.
     */
    private function githubStars(): int|false
    {
        $key = 'github-stars';

        return Cache::flexible($key, [3600, 86400], function () use ($key): int|false {
            try {
                $response = Http::acceptJson()
                    ->withHeaders(['User-Agent' => 'oxidize-for-laravel-website'])
                    ->connectTimeout(1)
                    ->timeout(2)
                    ->get('https://api.github.com/repos/'.Str::after(config('oxidize.repo'), 'github.com/'));

                $stars = $response->json('stargazers_count');

                if ($response->successful() && is_int($stars) && $stars >= 0) {
                    return $stars;
                }
            } catch (ConnectionException) {
                //
            }

            return Cache::get($key, false);
        });
    }
}
