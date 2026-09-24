<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketStatusHistory extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'ticket_status_histories';
    public $timestamps = false;
    protected $casts = [
        'created_at' => 'datetime',
    ];

    protected $fillable = [
        'ticket_id',
        'old_status',
        'new_status',
        'changed_by',
        'note',
        'created_at',
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class, 'ticket_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
