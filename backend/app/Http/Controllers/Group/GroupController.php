<?php

namespace App\Http\Controllers\Group;

use App\Http\Actions\Group\CreateGroupAction;
use App\Http\Actions\Group\DeleteGroupAction;
use App\Http\Actions\Group\GetGroupAction;
use App\Http\Actions\Group\SearchGroupsAction;
use App\Http\Actions\Group\UpdateGroupAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Group\CreateGroupRequest;
use App\Http\Requests\Group\UpdateGroupRequest;
use App\Models\Group;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class GroupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, SearchGroupsAction $action)
    {
        $search = (string) $request->input('search', '');

        return Inertia::render('admin/GroupsPage', [
            'groups' => $action->execute($search),
            'filters' => [
                'search' => $search,
            ],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function create(CreateGroupRequest $request, CreateGroupAction $action): RedirectResponse
    {
        $action->execute($request->validated());

        return redirect()->route('admin.groups');
    }

    /**
     * Display the specified resource.
     */
    public function show(Group $group, GetGroupAction $action): JsonResponse
    {
        return response()->json([
            'group' => $action->execute($group),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        UpdateGroupRequest $request,
        Group $group,
        UpdateGroupAction $action
    ): RedirectResponse {
        $action->execute($group, $request->validated());

        return redirect()->route('admin.groups');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(Group $group, DeleteGroupAction $action): RedirectResponse
    {
        $action->execute($group);

        return redirect()->route('admin.groups');
    }
}
