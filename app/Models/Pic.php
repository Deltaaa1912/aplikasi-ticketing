<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pic extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'user_id',
        'apps_id',
        'skills',
        'status_aktif',
        'diaktifkan',
    ];

    protected $casts = [
        'skills' => 'array',
        'status_aktif' => 'boolean',
        'diaktifkan' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function app()
    {
        return $this->belongsTo(ManajemenApp::class, 'apps_id');
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'pic_id');
    }
}
