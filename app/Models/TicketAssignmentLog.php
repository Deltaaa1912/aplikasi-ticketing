<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketAssignmentLog extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'ticket_assignment_logs';
    public $timestamps = false;

    protected $fillable = [
        'ticket_id',
        'assigned_to',
        'method',
        'created_at',
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class, 'ticket_id');
    }

    public function assignedPic()
    {
        return $this->belongsTo(Pic::class, 'assigned_to');
    }
}
