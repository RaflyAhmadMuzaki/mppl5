<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'ticket_id',
        'type',
        'title',
        'description',
        'incident_date',
        'category',
        'district',
        'agency',
        'address',
        'lat',
        'lng',
        'status',
        'reporter_name',
        'user_id',
        'is_anonymous',
        'is_secret',
        'officer_note',
        'photo_path',
        'upvote_count',
        'completed_at',
    ];

    protected $casts = [
        'is_anonymous' => 'boolean',
        'is_secret' => 'boolean',
        'lat' => 'float',
        'lng' => 'float',
        'upvote_count' => 'integer',
        'completed_at' => 'datetime',
        'incident_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function upvotes()
    {
        return $this->hasMany(ReportUpvote::class);
    }
}
