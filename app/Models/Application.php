<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [

        'user_id',
        'job_post_id',
        'status'

    ];


    /*
    |--------------------------------------------------------------------------
    | DEFAULT VALUES
    |--------------------------------------------------------------------------
    */

    protected $attributes = [

        'status' => 'pendiente',

    ];


    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    // trabajador
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // empleo
    public function jobPost()
    {
        return $this->belongsTo(JobPost::class);
    }
}