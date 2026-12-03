<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasFactory, HasUuids, Notifiable, SoftDeletes;

    protected $fillable = [
        'nama',
        'email',
        'nip',
        'no_wa',
        'password',
        'role',
        'department_id',
        'status_aktif',
        'is_online',
        'last_login_at',
        'created_by',
        'update_by',
        'deleted_by',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'status_aktif' => 'boolean',
        'is_online' => 'boolean',
        'last_login_at' => 'datetime',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function pic()
    {
        return $this->hasOne(Pic::class, 'user_id');
    }

    public function reportedTickets()
    {
        return $this->hasMany(Ticket::class, 'user_id');
    }

    public function verifiedTickets()
    {
        return $this->hasMany(Ticket::class, 'verified_by');
    }
}
