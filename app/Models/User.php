<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
        'role'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $casts = [
            'email_verified_at' => 'datetime'
        ];
        
    

    //encriptando password
    public function setPasswordAttribute($value){
        $this->attributes['password'] = bcrypt($value);
            
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class);
    }

    // Método helper para checar si un usuario tiene un permiso:
    public function hasPermission($permissionName)
    {
        if($this->role === 'administrador'){
            return true;
        }
        return $this->permissions()->where('name', $permissionName)->exists();
    }

    public function homeRoute()
    {
        return match($this->role) {
            'admin' => route('admin.home'),
            'extractor' => route('extractor.home'),
            'otroRol' => route('otroRol.home'),
            default => route('home'),
        };
    }

}
