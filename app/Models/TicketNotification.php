<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketNotification extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'ticket_notifications';
    public $timestamps = false;

    protected $fillable = [
        'ticket_id',
        'recipient',
        'channel',
        'event_type',
        'send_at',
        'status',
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class, 'ticket_id');
    }
}
