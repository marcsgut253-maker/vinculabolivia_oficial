<?php

namespace App\Http\Controllers;

use App\Models\JobPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobPostController extends Controller
{
    public function index()
    {
        $jobs = JobPost::latest()->get();
        return view('job-posts.index', compact('jobs'));
    }

    public function create()
    {
        if (Auth::user()->role !== 'empresa') {
        abort(403, 'No autorizado');
        }

        return view('job-posts.create');
    }

public function store(Request $request)
{
    if (Auth::user()->role !== 'empresa') {
        abort(403, 'No autorizado');
    }

    $request->validate([

        'title' => 'required',
        'description' => 'required',
        'location' => 'required',
        'salary' => 'required',
        'type' => 'required',
        'modality' => 'required',
        'skills' => 'required',
        'company' => 'required',
        'category' => 'required',

    ]);

    JobPost::create([

        'title' => $request->title,
        'description' => $request->description,
        'location' => $request->location,
        'salary' => $request->salary,
        'type' => $request->type,
        'modality' => $request->modality,
        'skills' => $request->skills,
        'company' => $request->company,
        'category' => $request->category,
        'user_id' => Auth::id(),

    ]);

    return redirect()->route('job-posts.index');
}
    public function show(JobPost $job)
    {
        return view('job-posts.show', compact('job'));
    }

    public function edit(JobPost $job_post)
    {
        return view('job-posts.edit', compact('job_post'));
    }

    public function update(Request $request, JobPost $job_post)
    {
        $job_post->update($request->all());
        return redirect()->route('job-posts.index');
    }

    public function destroy(JobPost $job_post)
    {
        $job_post->delete();
        return back();
    }
    
}