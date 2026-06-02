<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [

        'name',
        'email',
        'password',

        'role',

        // trabajador
        'ci',
        'telefono',

        // empresa
        'company_name',
        'nit',
        'sector',

        // CV
        'cv',

        // perfil premium
        'avatar',
        'bio',
        'profession',
        'skills',
        'location',
        'website',
        'linkedin',
        'banner',

    ];

    protected $hidden = [

        'password',
        'remember_token',

    ];

    // empleos publicados
    public function jobPosts()
    {
        return $this->hasMany(JobPost::class);
    }

    // postulaciones
    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}