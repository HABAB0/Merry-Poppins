<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Worker;
use Inertia\Inertia;

class AboutController extends Controller
{
    public function index()
    {
        return Inertia::render('aboutUs/AboutUsPage', [
            'workers' => Worker::query()
                ->with('status')
                ->orderBy('surname')
                ->orderBy('name')
                ->get(),
        ]);
    }
}
