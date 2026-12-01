<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SearchDemoController extends Controller
{
    public function __invoke(Request $request, string $runtime): JsonResponse
    {
        $validated = $request->validate(['q' => ['nullable', 'string', 'max:100']]);
        $path = match ($runtime) {
            'php' => '/catalog/api',
            'rust' => '/search/api',
            default => abort(404),
        };

        $start = hrtime(true);

        try {
            $response = Http::acceptJson()
                ->withoutRedirecting()
                ->connectTimeout(1)
                ->timeout(3)
                ->get(rtrim(config('oxidize.demo_origin'), '/').$path, ['q' => $validated['q'] ?? '']);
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
        ])->header('Cache-Control', 'no-store');
    }

    private function unavailable(): JsonResponse
    {
        return response()->json(['message' => 'The search backend is unavailable. Try again in a moment.'], 503)
            ->header('Cache-Control', 'no-store');
    }
}
