<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class BlogPostController extends Controller
{
    public function __invoke(string $post): View
    {
        $article = config("blog.{$post}");
        abort_unless(is_array($article), 404);

        return view('blog.show', ['slug' => $post, 'article' => $article]);
    }
}
