<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TroubleCategory extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'trouble_categories';

    protected $fillable = [
        'nama',
        'deskripsi',
        'target_sla_minutes',
        'default_priority',
    ];

    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'trouble_category_id');
    }
}
