<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManajemenApp extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'manajemen_apps';

    protected $fillable = [
        'nama',
        'url',
        'status_aktif',
    ];

    protected $casts = [
        'status_aktif' => 'boolean',
    ];

    public function features()
    {
        return $this->hasMany(Feature::class, 'apps_id');
    }

    public function pics()
    {
        return $this->hasMany(Pic::class, 'apps_id');
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'apps_id');
    }
}
