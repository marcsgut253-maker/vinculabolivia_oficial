<?php
use App\Models\JobPost;
use Illuminate\Http\Request;

class JobPostController extends Controller
{
    public function index()
    {
        $jobs = JobPost::latest()->get();
        return view('jobs.index', compact('jobs'));
    }

    public function create()
    {
        return view('jobs.create');
    }

    public function store(Request $request)
    {
        JobPost::create([
            'title' => $request->title,
            'description' => $request->description,
            'location' => $request->location,
            'user_id' => auth()->id(),
        ]);

        return redirect('/jobs');
    }
}