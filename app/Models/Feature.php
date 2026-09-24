<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'apps_id',
        'feature',
        'deskripsi_fitur',
        'status_aktif',
    ];

    protected $casts = [
        'status_aktif' => 'boolean',
    ];

    public function app()
    {
        return $this->belongsTo(ManajemenApp::class, 'apps_id');
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'feature_id');
    }
}
