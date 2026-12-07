<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ticket extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'ticket_number',
        'user_id',
        'reporter_email',
        'pic_id',
        'trouble_category_id',
        'apps_id',
        'feature_id',
        'gedung',
        'lantai',
        'sla_policy_id',
        'priority',
        'description',
        'kanal_pelaporan',
        'status',
        'waktu_awal',
        'waktu_selesai',
        'verified_by',
        'verified_date',
        'note_verified',
        'closed_at',
        'created_by',
        'update_by',
        'deleted_by',
    ];

    protected $casts = [
        'waktu_awal' => 'datetime',
        'waktu_selesai' => 'datetime',
        'verified_date' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pic()
    {
        return $this->belongsTo(Pic::class, 'pic_id');
    }

    public function category()
    {
        return $this->belongsTo(TroubleCategory::class, 'trouble_category_id');
    }

    public function app()
    {
        return $this->belongsTo(ManajemenApp::class, 'apps_id');
    }

    public function feature()
    {
        return $this->belongsTo(Feature::class, 'feature_id');
    }

    public function slaPolicy()
    {
        return $this->belongsTo(SlaPolicy::class, 'sla_policy_id');
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function statusHistories()
    {
        return $this->hasMany(TicketStatusHistory::class, 'ticket_id')->orderBy('created_at', 'desc');
    }

    public function assignmentLogs()
    {
        return $this->hasMany(TicketAssignmentLog::class, 'ticket_id')->orderBy('created_at', 'desc');
    }

    public function attachments()
    {
        return $this->hasMany(TicketAttachment::class, 'ticket_id');
    }

    public function feedback()
    {
        return $this->hasOne(Feedback::class, 'ticket_id');
    }

    public function messages()
    {
        return $this->hasMany(TicketMessage::class, 'ticket_id')->orderBy('created_at', 'asc');
    }
}
