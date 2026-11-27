<?php

namespace App\Http\Controllers\Kid;

use App\Http\Actions\Kid\CreateKidAction;
use App\Http\Actions\Kid\DeleteKidAction;
use App\Http\Actions\Kid\GetKidAction;
use App\Http\Actions\Kid\SearchKidsAction;
use App\Http\Actions\Kid\UpdateKidAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Kid\CreateKidRequest;
use App\Http\Requests\Kid\UpdateKidRequest;
use App\Models\Group;
use App\Models\Kid;
use App\Models\PricingPlan;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class KidController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, SearchKidsAction $action)
    {
        $search = (string) $request->input('search', '');
        $groupId = (string) $request->input('group_id', '');

        return Inertia::render('admin/KidsPage', [
            'kids' => $action->execute($search, $groupId),
            'groups' => Group::orderBy('name')->get(['id', 'name']),
            'pricingPlans' => PricingPlan::orderBy('name')->get(['id', 'name']),
            'parents' => User::query()
                ->whereHas('role', fn ($query) => $query->where('name', 'parent'))
                ->orderBy('surname')
                ->orderBy('name')
                ->get(['id', 'name', 'surname', 'patronymic']),
            'filters' => [
                'search' => $search,
                'group_id' => $groupId,
            ],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function create(CreateKidRequest $request, CreateKidAction $action): RedirectResponse
    {
        $action->execute($request->validated());

        return redirect()->route('admin.kids');
    }

    /**
     * Display the specified resource.
     */
    public function show(Kid $kid, GetKidAction $action): JsonResponse
    {
        return response()->json([
            'kid' => $action->execute($kid),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        UpdateKidRequest $request,
        Kid $kid,
        UpdateKidAction $action
    ): RedirectResponse {
        $action->execute($kid, $request->validated());

        return redirect()->route('admin.kids');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(Kid $kid, DeleteKidAction $action): RedirectResponse
    {
        $action->execute($kid);

        return redirect()->route('admin.kids');
    }
}
