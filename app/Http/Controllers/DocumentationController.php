<?php

namespace App\Http\Controllers;

use DOMDocument;
use DOMXPath;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class DocumentationController extends Controller
{
    public function show(string $page = 'introduction'): View
    {
        $groups = config('documentation');
        $pages = array_merge(...array_values($groups));
        abort_unless(isset($pages[$page]), 404);

        $slugs = array_keys($pages);
        $position = array_search($page, $slugs, true);

        return view('docs.show', [
            'groups' => $groups,
            'page' => $page,
            'article' => $pages[$page],
            'next' => $slugs[$position + 1] ?? null,
            'previous' => $slugs[$position - 1] ?? null,
            'pages' => $pages,
        ]);
    }

    public function search(Request $request): Response|JsonResponse
    {
        $input = $request->query('q');
        $query = is_string($input) ? mb_substr(trim($input), 0, 120) : '';
        $terms = preg_split('/\s+/u', mb_strtolower($query), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $groups = config('documentation');
        $results = [];

        if ($terms !== []) {
            foreach (array_merge(...array_values($groups)) as $slug => $article) {
                $document = new DOMDocument;
                $html = view("docs.{$slug}", ['article' => $article])->render();
                $document->loadHTML('<!doctype html><meta charset="UTF-8">'.$html, LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);
                $xpath = new DOMXPath($document);

                // Notes for screen readers, such as "(opens in a new tab)", aren't part of the article.
                foreach ($xpath->query('//*[@class="sr-only"]') as $note) {
                    $note->remove();
                }

                foreach ($xpath->query('//section[@data-doc-section]') as $section) {
                    $id = $section->getAttribute('id');
                    $heading = $article['sections'][$id];
                    $blocks = [];
                    foreach ($xpath->query('.//p | .//li | .//dt | .//dd | .//pre | .//h3', $section) as $block) {
                        $blocks[] = trim($block->textContent);
                    }
                    $body = preg_replace('/\s+/u', ' ', implode(' ', $blocks));
                    $label = mb_strtolower($article['title'].' '.$heading);
                    $haystack = mb_strtolower($label.' '.$body);
                    $score = 0;

                    foreach ($terms as $term) {
                        if (! str_contains($haystack, $term)) {
                            continue 2;
                        }

                        $score += str_contains($label, $term) ? 3 : 1;
                    }

                    $match = mb_stripos($body, $terms[0]);
                    $start = $match === false ? 0 : max(0, $match - 55);
                    if ($start > 0) {
                        $space = mb_strpos($body, ' ', $start);
                        $start = $space === false || $space >= $match ? $start : $space + 1;
                    }
                    $excerpt = mb_substr($body, $start, 155);

                    $results[] = [
                        'page' => $article['title'],
                        'heading' => $heading,
                        'url' => route('docs.show', $slug, absolute: false).'#'.$id,
                        'excerpt' => ($start > 0 ? '…' : '').$excerpt.($start + mb_strlen($excerpt) < mb_strlen($body) ? '…' : ''),
                        'score' => $score,
                    ];
                }
            }

            usort($results, fn (array $a, array $b): int => $b['score'] <=> $a['score']);
            $results = array_slice($results, 0, 12);
        }

        if ($request->expectsJson()) {
            return response()->json(['results' => $results])->header('Vary', 'Accept');
        }

        return response()->view('docs.search', compact('groups', 'query', 'results'))->header('Vary', 'Accept');
    }
}
