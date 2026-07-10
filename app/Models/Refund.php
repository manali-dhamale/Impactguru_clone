<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Refund extends Model
{
    protected $fillable = [
        'donation_id',
        'campaign_id',
        'donor_email',
        'total_donation_amount',
        'refund_amount',
        'refund_reason',
        'payment_response'
    ];
}
