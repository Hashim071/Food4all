<?php

// App\Models\Campaign.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon; // <-- important

class Campaign extends Model
{
    use HasFactory;

    protected $fillable = [
        'ngo_id',
        'category_id',
        'title',
        'description',
        'meal_type',
        'serve_date',
        'start_time',
        'end_time',
        'status',
        'image',
        'amount',

    ];

    protected $casts = [
        'serve_date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time'   => 'datetime:H:i',
    ];

    // ... your relations & boot() stay the same ...

    public function ngo()
    {
        return $this->belongsTo(User::class, 'ngo_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // app/Models/Campaign.php
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Handle the file upload for the campaign's image.
     */
    public static function boot()
    {
        parent::boot();

        static::saving(function ($campaign) {
            if (request()->hasFile('image')) {
                $campaign->image = request()->file('image')->store('campaigns', 'public');
            }
        });
    }

    public function getStatusAttribute($value)
    {
        // Agar DB me completed hai → always completed
        if ($value === 'completed') {
            return 'completed';
        }

        // Agar DB me closed hai → always closed
        if ($value === 'closed') {
            return 'closed';
        }

        // Guard: need both date & end_time
        if (!$this->serve_date || !$this->end_time) {
            return $value;
        }

        // Normalize to strings
        $dateStr = $this->serve_date instanceof Carbon
            ? $this->serve_date->format('Y-m-d')
            : (string) $this->serve_date;

        $endStr = $this->end_time instanceof Carbon
            ? $this->end_time->format('H:i')
            : (string) $this->end_time;

        try {
            $deadline = Carbon::createFromFormat('Y-m-d H:i', "{$dateStr} {$endStr}");
        } catch (\Throwable $e) {
            return $value;
        }

        // Agar abhi time pass ho gaya hai → closed else jo DB me hai wahi
        return now()->greaterThan($deadline) ? 'closed' : $value;
    }
    public function checkCompletion()
    {
        if ($this->amount <= 0 && $this->status !== 'completed') {
            $this->update([
                'amount' => 0,
                'status' => 'completed',
            ]);
        }
    }
    public function isCompleted(): bool
    {
        return $this->status === 'completed' || $this->status === 'closed' || $this->amount <= 0;
    }
}
