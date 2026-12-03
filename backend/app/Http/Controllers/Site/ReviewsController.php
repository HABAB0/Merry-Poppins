<?php

namespace App\Http\Controllers\Site;

use App\Http\Actions\Commentary\CreateCommentaryAction;
use App\Http\Actions\Commentary\SortCommentariesAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Commentary\CreateSiteCommentaryRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class ReviewsController extends Controller
{
    /**
     * Display the public reviews page.
     */
    public function index(SortCommentariesAction $action)
    {
        return Inertia::render('reviews/ReviewsPage', [
            'reviews' => $action->execute('best'),
        ]);
    }

    /**
     * Store a review from the current user.
     */
    public function store(
        CreateSiteCommentaryRequest $request,
        CreateCommentaryAction $action
    ): RedirectResponse {
        $data = $request->validated();
        $data['user_id'] = Auth::id();

        $action->execute($data);

        return redirect()->route('reviews');
    }
}
