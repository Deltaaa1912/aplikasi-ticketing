<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketMessage extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'ticket_id',
        'reply_to_id',
        'sender_id',
        'sender_name',
        'sender_type',
        'message',
        'is_internal',
        'attachment_path',
        'edited_at',
        'deleted_for_all_at',
        'deleted_for_reporter',
        'deleted_for_staff_ids',
    ];

    protected $casts = [
        'is_internal' => 'boolean',
        'edited_at' => 'datetime',
        'deleted_for_all_at' => 'datetime',
        'deleted_for_reporter' => 'boolean',
        'deleted_for_staff_ids' => 'array',
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class, 'ticket_id');
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function replyTo()
    {
        return $this->belongsTo(TicketMessage::class, 'reply_to_id');
    }
}
