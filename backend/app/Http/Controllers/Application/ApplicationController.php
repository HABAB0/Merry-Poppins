<?php

namespace App\Http\Controllers\Application;

use App\Http\Actions\Application\CreateApplicationAction;
use App\Http\Actions\Application\DeleteApplicationAction;
use App\Http\Actions\Application\GetApplicationAction;
use App\Http\Actions\Application\SearchApplicationsAction;
use App\Http\Actions\Application\UpdateApplicationAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Application\CreateApplicationRequest;
use App\Http\Requests\Application\UpdateApplicationRequest;
use App\Models\Application;
use App\Models\ApplicationStatus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, SearchApplicationsAction $action)
    {
        $search = (string) $request->input('search', '');
        $status = (string) $request->input('status', '');

        return Inertia::render('admin/ApplicationsPage', [
            'applications' => $action->execute($search, $status),
            'statuses' => ApplicationStatus::orderBy('id')->get(['id', 'name']),
            'filters' => [
                'search' => $search,
                'status' => $status,
            ],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function create(
        CreateApplicationRequest $request,
        CreateApplicationAction $action
    ): RedirectResponse {
        $action->execute($request->validated());

        return redirect()->route('admin.applications');
    }

    /**
     * Display the specified resource.
     */
    public function show(Application $application, GetApplicationAction $action): JsonResponse
    {
        return response()->json([
            'application' => $action->execute($application),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        UpdateApplicationRequest $request,
        Application $application,
        UpdateApplicationAction $action
    ): RedirectResponse {
        $action->execute($application, $request->validated());

        return redirect()->route('admin.applications');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(Application $application, DeleteApplicationAction $action): RedirectResponse
    {
        $action->execute($application);

        return redirect()->route('admin.applications');
    }
}
