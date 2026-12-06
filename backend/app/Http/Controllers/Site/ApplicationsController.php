<?php

namespace App\Http\Controllers\Site;

use App\Http\Actions\Application\CreateApplicationAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Application\CreateSiteApplicationRequest;
use Illuminate\Http\RedirectResponse;

class ApplicationsController extends Controller
{
    /**
     * Store an application submitted from the public site.
     */
    public function store(
        CreateSiteApplicationRequest $request,
        CreateApplicationAction $action
    ): RedirectResponse {
        $data = $request->validated();
        $data['status'] = 'new';

        $action->execute($data);

        return redirect()->back();
    }
}
