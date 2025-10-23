<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'campaign_id',
        'donor_id',
        'servings',
        'contact',
        'notes',
        'status',
        'booked_at',
    ];

    protected $casts = [
        'booked_at' => 'datetime',
    ];

    // Relationships
    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function donor()
    {
        return $this->belongsTo(User::class, 'donor_id');
    }

    // Indirect NGO (via Campaign)
    public function ngo()
    {
        return $this->hasOneThrough(
            User::class,       // final related model
            Campaign::class,   // intermediate model
            'id',              // foreign key on campaigns (campaigns.id)
            'id',              // primary key on users
            'campaign_id',     // foreign key on bookings
            'ngo_id'           // foreign key on campaigns
        );
    }

    // Handy scope
    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }
}
