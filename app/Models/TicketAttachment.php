<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketAttachment extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'ticket_attachments';
    public $timestamps = false;

    protected $fillable = [
        'ticket_id',
        'file_url',
        'file_type',
        'uploaded_at',
        'uploaded_by',
    ];

    public function ticket()
    {
        return $this->belongsTo(Ticket::class, 'ticket_id');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
