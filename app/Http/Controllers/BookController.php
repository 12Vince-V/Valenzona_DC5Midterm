<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class JobController extends Controller
{
    public function index()
    {
        $jobs = Job::where('user_id', auth()->id())->get();

        return Inertia::render('Jobs/Index', [
            'jobs' => $jobs,
        ]);
    }

    public function create()
    {
        return Inertia::render('Jobs/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'salary' => 'nullable|string',
        ]);

        $validated['user_id'] = auth()->id();

        Job::create($validated);

        return redirect()->route('jobs.index');
    }
}
