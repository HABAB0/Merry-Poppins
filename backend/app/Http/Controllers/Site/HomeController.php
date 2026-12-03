<?php

namespace App\Http\Controllers\Site;

use App\Http\Actions\Commentary\SortCommentariesAction;
use App\Http\Controllers\Controller;
use Inertia\Inertia;

class HomeController extends Controller
{
    /**
     * Display the public home page.
     */
    public function index(SortCommentariesAction $action)
    {
        return Inertia::render('home/HomePage', [
            'reviews' => $action->execute('best')->take(3)->values(),
        ]);
    }
}
