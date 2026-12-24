<?php

namespace App\Http\Controllers;

use Closure;
use GuzzleHttp\Utils;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SearchDemoController extends Controller
{
    // How long each app keeps answering the same search. The demo page names this number too.
    private const WINDOW_MS = 100;

    public function __invoke(Request $request, string $runtime): JsonResponse
    {
        $validated = $request->validate(['q' => ['nullable', 'string', 'max:100']]);
        $path = match ($runtime) {
            'php' => '/catalog/api',
            'rust' => '/search/api',
            default => abort(404),
        };

        $url = rtrim(config('oxidize.demo_origin'), '/').$path;
        $query = ['q' => $validated['q'] ?? ''];

        // One handler for all requests keeps the connection open between them.
        $client = Http::acceptJson()
            ->setHandler(Utils::chooseHandler())
            ->withoutRedirecting()
            ->connectTimeout(1)
            ->timeout(3);

        $start = hrtime(true);

        try {
            $response = $client->get($url, $query);
        } catch (ConnectionException) {
            return $this->unavailable();
        }

        $responseMs = (hrtime(true) - $start) / 1_000_000;
        $products = $response->json('products');

        if (! $response->successful() || ! is_array($products) || ! array_is_list($products)) {
            return $this->unavailable();
        }

        return response()->json([
            'products' => $products,
            'response_ms' => round($responseMs, 2),
            ...$this->repeat(fn () => $client->get($url, $query)),
        ])->header('Cache-Control', 'no-store');
    }

    /**
     * Repeats the search, one request after another, for the length of the window.
     *
     * @return array{answers: int, slowest_ms: float|null}
     */
    private function repeat(Closure $search): array
    {
        $answers = 0;
        $slowest = null;
        $start = hrtime(true);
        $end = $start + self::WINDOW_MS * 1_000_000;

        try {
            while ($start <= $end && $search()->successful()) {
                $now = hrtime(true);
                $slowest = max($slowest, $now - $start);
                // The last answer can arrive too late to count, but it can still be the slowest.
                $answers += $now <= $end ? 1 : 0;
                $start = $now;
            }
        } catch (ConnectionException) {
            // The answers that did arrive still count.
        }

        return ['answers' => $answers, 'slowest_ms' => $slowest === null ? null : round($slowest / 1_000_000, 2)];
    }

    private function unavailable(): JsonResponse
    {
        return response()->json(['message' => 'The search backend is unavailable. Try again in a moment.'], 503)
            ->header('Cache-Control', 'no-store');
    }
}
