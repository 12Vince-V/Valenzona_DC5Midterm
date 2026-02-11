<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class ApplicantController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'job_id' => 'required|exists:jobs,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'resume' => 'nullable|string',
        ]);

        Applicant::create($validated);

        return redirect()->back();
    }

    public function index(Job $job)
    {
        $this->authorize('view', $job);

        $applicants = $job->applicants()->get();

        return Inertia::render('Jobs/Applicants', [
            'job' => $job,
            'applicants' => $applicants,
        ]);
    }

    /**
     * List all applicants for jobs owned by the current user.
     */
    public function indexAll()
    {
        $applicants = Applicant::whereHas('job', function ($q) {
            $q->where('user_id', auth()->id());
        })->with('job')->get();

        return Inertia::render('Applicants/Index', [
            'applicants' => $applicants,
        ]);
    }
}
