<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AllDonors extends Model
{
    use HasFactory;

    protected $table = 'all_donors';

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'address',
        'type',
        'food_offered',
        'role',
        'status',
    ];

    // Relationship with User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function donations()
    {
        return $this->hasMany(Donation::class, 'all_donor_id');
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function getFullNameAttribute()
    {
        return ucfirst($this->name); // Customizing for example.
    }
}
