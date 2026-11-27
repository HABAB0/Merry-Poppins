<?php

namespace App\Http\Controllers\Commentary;

use App\Http\Actions\Commentary\CreateCommentaryAction;
use App\Http\Actions\Commentary\DeleteCommentaryAction;
use App\Http\Actions\Commentary\GetCommentaryAction;
use App\Http\Actions\Commentary\SortCommentariesAction;
use App\Http\Actions\Commentary\UpdateCommentaryAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Commentary\CreateCommentaryRequest;
use App\Http\Requests\Commentary\UpdateCommentaryRequest;
use App\Models\Commentary;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CommentaryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, SortCommentariesAction $action)
    {
        $sort = (string) $request->input('sort', 'best');

        return Inertia::render('admin/ReviewsPage', [
            'commentaries' => $action->execute($sort),
            'users' => User::orderBy('surname')->get(['id', 'name', 'surname', 'login']),
            'filters' => [
                'sort' => $sort,
            ],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function create(
        CreateCommentaryRequest $request,
        CreateCommentaryAction $action
    ): RedirectResponse {
        $action->execute($request->validated());

        return redirect()->route('admin.reviews');
    }

    /**
     * Display the specified resource.
     */
    public function show(Commentary $commentary, GetCommentaryAction $action): JsonResponse
    {
        return response()->json([
            'commentary' => $action->execute($commentary),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        UpdateCommentaryRequest $request,
        Commentary $commentary,
        UpdateCommentaryAction $action
    ): RedirectResponse {
        $action->execute($commentary, $request->validated());

        return redirect()->route('admin.reviews');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(Commentary $commentary, DeleteCommentaryAction $action): RedirectResponse
    {
        $action->execute($commentary);

        return redirect()->route('admin.reviews');
    }
}
