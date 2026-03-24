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
        'role',
        'password',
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
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function projects(){
        return $this->belongsToMany(Project::class);
    }
    // public function tasks(){
    //     return $this->belongsToMany(Task::class);
    // }
    public function timeLogs(){
        return $this->hasMany(TimeLog::class);
    }
    public function isAdmin()
    {
        return $this->role === 'admin';
    }
    public function isManager(){
        return $this->role === 'manager';
    }
    public function isEmployee(){
        return $this->role === 'employee';
    }
}
