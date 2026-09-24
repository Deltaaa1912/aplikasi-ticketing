<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SlaPolicy extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'sla_policies';

    protected $fillable = [
        'priority',
        'response_time_minutes',
        'resolution_time_minutes',
        'description',
        'status_aktif',
    ];

    protected $casts = [
        'status_aktif' => 'boolean',
    ];

    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'sla_policy_id');
    }
}
