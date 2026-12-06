<?php

namespace App\Http\Controllers\Site;

use App\Http\Actions\Commentary\SortCommentariesAction;
use App\Http\Actions\News\ListNewsAction;
use App\Http\Controllers\Controller;
use Inertia\Inertia;

class HomeController extends Controller
{
    /**
     * Display the public home page.
     */
    public function index(
        SortCommentariesAction $commentaries,
        ListNewsAction $news
    ) {
        return Inertia::render('home/HomePage', [
            'reviews' => $commentaries->execute('best')->take(3)->values(),
            'news' => $news->execute()->take(3)->values(),
        ]);
    }
}
