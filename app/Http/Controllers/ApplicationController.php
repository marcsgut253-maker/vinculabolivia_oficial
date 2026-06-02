<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobPost;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | POSTULAR A EMPLEO
    |--------------------------------------------------------------------------
    */
    public function store(JobPost $job)
    {
        // SOLO TRABAJADORES
        if (Auth::user()->role !== 'trabajador') {

            abort(403);

        }

        // VERIFICAR SI YA POSTULÓ
        $alreadyApplied = Application::where('user_id', Auth::id())
            ->where('job_post_id', $job->id)
            ->exists();

        if ($alreadyApplied) {

            return back()->with('error', 'Ya postulaste a este empleo');

        }

        // CREAR POSTULACIÓN
        Application::create([

            'user_id' => Auth::id(),
            'job_post_id' => $job->id,
            'status' => 'pendiente'

        ]);

        return back()->with('success', 'Postulación enviada correctamente');
    }


    /*
    |--------------------------------------------------------------------------
    | VER POSTULACIONES
    |--------------------------------------------------------------------------
    */
    public function index(JobPost $job)
    {
        // SOLO EMPRESAS
        if (Auth::user()->role !== 'empresa') {

            abort(403);

        }

        // OBTENER POSTULACIONES
        $applications = $job->applications()
            ->with('user')
            ->latest()
            ->get();

        return view('applications.index', compact(
            'applications',
            'job'
        ));
    }
}