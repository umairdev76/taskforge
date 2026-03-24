<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'client_id',
        'created_by',
        'status',
        'description',
        'status',
        'start_date',
        'due_date',
        'archived_at',
    ];
    public function client(){
        return $this->belongsTo(Client::class, 'client_id');        
    }
    public function creator(){
        return $this->belongsTo(User::class, 'created_by');
    }
    public function users(){
        return $this->belongsToMany(User::class);
    }
    public function tasks(){
        return $this->hasMany(Task::class,'project_id');
    }
    public function audit_logs(){
        return $this->hasMany(AuditLog::class);
    }
    public function members(){
        return $this->belongsToMany(User::class,'project_user');
    }
}
