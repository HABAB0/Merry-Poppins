<?php

namespace App\Http\Controllers\Site;

use App\Http\Actions\News\ListNewsAction;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;

class NewsController extends Controller
{
    /**
     * Display the public news page.
     */
    public function index(Request $request, ListNewsAction $action)
    {
        $categoryId = (string) $request->input('category_id', '');

        return Inertia::render('news/NewsPage', [
            'news' => $action->paginate('', $categoryId, 6),
            'categories' => Category::orderBy('name')->get(['id', 'name']),
            'filters' => [
                'category_id' => $categoryId,
            ],
        ]);
    }
}
