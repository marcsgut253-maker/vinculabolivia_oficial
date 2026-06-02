<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobPost extends Model
{
    protected $fillable = [

        /*
        |--------------------------------------------------------------------------
        | CORE
        |--------------------------------------------------------------------------
        */

        'title',
        'description',
        'location',
        'user_id',

        /*
        |--------------------------------------------------------------------------
        | EMPLOYMENT
        |--------------------------------------------------------------------------
        */

        'company',
        'salary',
        'type',
        'modality',
        'skills',
        'category',

        /*
        |--------------------------------------------------------------------------
        | MEDIA
        |--------------------------------------------------------------------------
        */

        'logo',

    ];


    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    // empresa
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // postulaciones
    public function applications()
    {
        return $this->hasMany(Application::class);
    }


    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    public function isFormal()
    {
        return $this->category === 'formal';
    }

    public function isInformal()
    {
        return $this->category === 'informal';
    }
}