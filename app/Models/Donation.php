<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    use HasFactory;

    protected $fillable = ['campaign_id','order_id', 'donor_name','donor_email', 'amount','refunded_amount', 
        'refund_count', 'payment_status','payment_method', 
    'payment_response','refund_reason'];

    // returns campi that owns this donation
    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }
}