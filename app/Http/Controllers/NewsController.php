<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Services\MembershipService;

class NewsController extends Controller
{
    public function index()
    {
        return view('news');
    }

    public function show(string $slug, MembershipService $membershipService)
    {
        $article = Article::where('slug', $slug)
            ->where('status', 'published')
            ->first();

        if (! $article) {
            abort(404, 'Artikel tidak ditemukan.');
        }

        $canReadFull = ! $article->is_premium;

        if ($article->is_premium && auth()->check()) {
            $canReadFull = $membershipService->hasActiveMembership(auth()->user());
        }

        return view('article', [
            'article' => $article,
            'locked' => ! $canReadFull,
        ]);
    }
}
