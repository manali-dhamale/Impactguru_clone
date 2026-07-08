<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    use HasFactory;

    // Allow these fields to be saved to the database
    protected $fillable = [
        'user_id', 
        'title', 
        'patient_name', 
        'target_amount', 
        'story', 
        'banner_image'
    ];

    //  Define the relationship: A campaign belongs to one user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // A campaign has many donations
    public function donations()
    {
        return $this->hasMany(Donation::class);
    }

}