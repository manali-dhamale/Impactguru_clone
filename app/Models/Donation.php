<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    use HasFactory;

    protected $fillable = ['campaign_id','order_id', 'donor_name', 'amount', 'payment_status'];

    // returns campi that owns this donation
    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }
}