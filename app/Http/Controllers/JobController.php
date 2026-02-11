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

        $job = Job::create($validated);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['job' => $job], 201);
        }

        return redirect()->route('jobs.index');
    }

    /**
     * Autosave endpoint: create or update a job and return JSON.
     */
    public function autosave(Request $request)
    {
        $data = $request->validate([
            'id' => 'sometimes|integer|exists:jobs,id',
            'title' => 'nullable|string|max:255',
            'company' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'salary' => 'nullable|string',
        ]);

        if (!auth()->check()) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        if (!empty($data['id'])) {
            $job = Job::where('id', $data['id'])->where('user_id', auth()->id())->first();
            if (!$job) {
                return response()->json(['message' => 'Not found or unauthorized'], 404);
            }

            $job->update(collect($data)->except('id')->toArray());
        } else {
            $data['user_id'] = auth()->id();
            $job = Job::create($data);
        }

        return response()->json(['job' => $job], 200);
    }

    public function show(Job $job)
    {
        $job->load('user');

        $applicants = [];
        if (auth()->check() && auth()->id() === $job->user_id) {
            $applicants = $job->applicants()->get();
        }

        return Inertia::render('Jobs/Show', [
            'job' => $job,
            'applicants' => $applicants,
        ]);
    }
}
