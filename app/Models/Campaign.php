<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'message_template_id',
        'status',
        'target_grup',
        'total_recipients',
        'sent_count',
        'failed_count',
        'pending_count',
        'scheduled_at',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'scheduled_at'  => 'datetime',
        'started_at'    => 'datetime',
        'completed_at'  => 'datetime',
    ];

    public function template()
    {
        return $this->belongsTo(MessageTemplate::class, 'message_template_id');
    }

    public function messages()
    {
        return $this->hasMany(CampaignMessage::class);
    }

    public function getProgressPercentageAttribute(): float
    {
        if ($this->total_recipients === 0) return 0;
        return round(($this->sent_count + $this->failed_count) / $this->total_recipients * 100, 1);
    }
}
