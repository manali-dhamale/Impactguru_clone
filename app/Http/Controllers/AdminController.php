<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Campaign;
use App\Models\Donation;

class AdminController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::latest()->get(); // Get EVERY campaign, not just the logged-in user's
        return view('admin.dashboard', ['campaigns' => $campaigns]);
    }

    //  Show campaign details and donation table
    public function show($id)
    {
        $campaign = Campaign::findOrFail($id);
        // Get all donations for this specific campaign
        $donations = $campaign->donations()->latest()->get(); 
        
        return view('admin.campaign-details', [
            'campaign' => $campaign,
            'donations' => $donations
        ]);
    }

    
    public function refund($donation_id)
    {
        $donation = Donation::findOrFail($donation_id);
        
        // Change the status to refunded and save to database
        $donation->payment_status = '3'; //refunded
        $donation->save();

        // Send the admin back to the page they were just on
        return back();
}
}