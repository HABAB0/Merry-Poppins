<?php

namespace App\Http\Controllers\Worker;

use App\Http\Actions\Worker\CreateWorkerAction;
use App\Http\Actions\Worker\DeleteWorkerAction;
use App\Http\Actions\Worker\GetWorkerAction;
use App\Http\Actions\Worker\SearchWorkersAction;
use App\Http\Actions\Worker\UpdateWorkerAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Worker\CreateWorkerRequest;
use App\Http\Requests\Worker\UpdateWorkerRequest;
use App\Models\Worker;
use App\Models\WorkerStatus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class WorkerController extends Controller
{
    public function index(Request $request, SearchWorkersAction $action)
    {
        $search = (string) $request->input('search', '');
        $statusId = (string) $request->input('status_id', '');

        return Inertia::render('admin/StaffPage', [
            'workers' => $action->execute($search, $statusId),
            'workerStatuses' => WorkerStatus::orderBy('name')->get(['id', 'name']),
            'filters' => [
                'search' => $search,
                'status_id' => $statusId,
            ],
        ]);
    }

    public function create(CreateWorkerRequest $request, CreateWorkerAction $action): RedirectResponse
    {
        $action->execute($request->validated());

        return redirect()->route('admin.staff');
    }

    public function show(Worker $worker, GetWorkerAction $action): JsonResponse
    {
        return response()->json([
            'worker' => $action->execute($worker),
        ]);
    }

    public function update(UpdateWorkerRequest $request, Worker $worker, UpdateWorkerAction $action): RedirectResponse
    {
        $action->execute($worker, $request->validated());

        return redirect()->route('admin.staff');
    }

    public function delete(Worker $worker, DeleteWorkerAction $action): RedirectResponse
    {
        $action->execute($worker);

        return redirect()->route('admin.staff');
    }
}
