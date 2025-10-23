<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'all_donor_id',
        'campaign_id',
        'donation_type',
        'food_details',
        'expiry_time',
        'pickup_option',
        'amount',
        'payment_method',
        'bank_reference',
        'status',
    ];

    protected $casts = [
        'expiry_time' => 'datetime', // ensures proper Carbon handling
    ];
    // Direct relation with User (for name, email)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    // Relationships
    public function donor()
    {
        return $this->belongsTo(AllDonors::class, 'all_donor_id');
    }

    public function campaign()
    {
        return $this->belongsTo(Campaign::class, 'campaign_id');
    }

    protected static function booted()
    {
        static::updated(function ($donation) {
            if ($donation->isDirty('status') && $donation->all_donor_id) {
                $donor = $donation->donor; // make sure donor relationship exists
                $donor->update(['status' => $donation->status]);
            }
        });
    }
}
