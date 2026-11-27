<?php

namespace App\Http\Controllers\News;

use App\Http\Actions\News\CreateNewsAction;
use App\Http\Actions\News\DeleteNewsAction;
use App\Http\Actions\News\GetNewsAction;
use App\Http\Actions\News\ListNewsAction;
use App\Http\Actions\News\UpdateNewsAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\News\CreateNewsRequest;
use App\Http\Requests\News\UpdateNewsRequest;
use App\Models\Category;
use App\Models\News;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, ListNewsAction $action)
    {
        $search = (string) $request->input('search', '');
        $categoryId = (string) $request->input('category_id', '');

        return Inertia::render('admin/NewsPage', [
            'news' => $action->execute($search, $categoryId),
            'categories' => Category::orderBy('name')->get(['id', 'name']),
            'filters' => [
                'search' => $search,
                'category_id' => $categoryId,
            ],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function create(CreateNewsRequest $request, CreateNewsAction $action): RedirectResponse
    {
        $action->execute($request->validated());

        return redirect()->route('admin.news');
    }

    /**
     * Display the specified resource.
     */
    public function show(News $news, GetNewsAction $action): JsonResponse
    {
        return response()->json([
            'news' => $action->execute($news),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        UpdateNewsRequest $request,
        News $news,
        UpdateNewsAction $action
    ): RedirectResponse {
        $action->execute($news, $request->validated());

        return redirect()->route('admin.news');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(News $news, DeleteNewsAction $action): RedirectResponse
    {
        $action->execute($news);

        return redirect()->route('admin.news');
    }
}
