<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;
    protected $fillable = [
        'project_id',
        'title',
        'description',
        'status',
        'due_date',
    ];
    protected $casts = [
        'due_date' => 'date',
    ];
    public function project(){
        return $this->belongsTo(Project::class, 'project_id');
    }
    // public function users(){
    //     return $this->belongsToMany(User::class);
    // }
    public function timeLogs(){
        return $this->hasMany(TimeLog::class);
    }

}
