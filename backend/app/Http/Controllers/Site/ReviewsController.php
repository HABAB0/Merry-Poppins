<?php

namespace App\Http\Controllers\Site;

use App\Http\Actions\Commentary\CreateCommentaryAction;
use App\Http\Actions\Commentary\SortCommentariesAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Commentary\CreateSiteCommentaryRequest;
use App\Models\Commentary;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class ReviewsController extends Controller
{
    /**
     * Display the public reviews page.
     */
    public function index(Request $request, SortCommentariesAction $action)
    {
        $rating = $request->integer('rating');
        $rating = in_array($rating, [3, 4, 5], true) ? $rating : null;

        $allReviews = Commentary::query()->get(['rating']);
        $total = $allReviews->count();
        $sum = (int) $allReviews->sum('rating');

        $distribution = collect([5, 4, 3, 2, 1])->map(function (int $stars) use ($allReviews, $total): array {
            $count = $allReviews->where('rating', $stars)->count();

            return [
                'stars' => $stars,
                'count' => $count,
                'width' => $total > 0 ? round(($count / $total) * 100, 2) : 0,
            ];
        })->values();

        return Inertia::render('reviews/ReviewsPage', [
            'reviews' => $action->paginate('best', $rating, 6),
            'filters' => [
                'rating' => $rating,
            ],
            'reviewStats' => [
                'total' => $total,
                'average' => $total > 0 ? round($sum / $total, 1) : 0,
            ],
            'ratingDistribution' => $distribution,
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
