<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Campaign;
use App\Models\Donation;
use App\Models\User;
use App\Models\Refund;


class AdminController extends Controller
{
public function index()
{
    //  Calculate high-level platform metrics
    $totalUsers = User::count();
    $totalCampaigns = Campaign::count();
    
    // Count successful donations and sum the money
    $totalDonationsCount = Donation::where('payment_status', 1)->count();
    $totalFundsRaised = Donation::where('payment_status', 1)->sum('amount');
    
    // Count refunded donations and sum the lost money
    $totalRefundsCount = Donation::where('payment_status', 3)->count();
    $totalFundsRefunded = Donation::where('payment_status', 3)->sum('amount');

    //  Pass these metrics to the new dashboard view
    return view('admin.dashboard', compact(
        'totalUsers', 
        'totalCampaigns', 
        'totalDonationsCount', 
        'totalFundsRaised',
        'totalRefundsCount',
        'totalFundsRefunded'
    ));
}

public function campaigns(Request $request)
    {
        // Grab the search term
        $search = $request->input('search');

        //  Start a query
        $query = Campaign::with('user');

        // Apply the search filter if the admin typed something
        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'LIKE', "%{$search}%")
                                ->orWhere('email', 'LIKE', "%{$search}%")
                                ->orWhere('id', $search);
                  });
            });
        }

        //  Get the results
        $campaigns = $query->latest()->get();

        //  Return the new view
        return view('admin.campaigns', compact('campaigns', 'search'));
    }


    public function donations(Request $request)
    {
        // Grab the search term
        $search = $request->input('search');

        // Start a query on the Donation model, and pull in the Campaign data too
        $query = Donation::with('campaign');

        // Apply the search filter
        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                // Search by donor name or exact donation ID
                $q->where('donor_name', 'LIKE', "%{$search}%")
                  ->orWhere('id', $search)
                  // OR search by the related Campaign Title
                  ->orWhereHas('campaign', function($campaignQuery) use ($search) {
                      $campaignQuery->where('title', 'LIKE', "%{$search}%");
                  });
            });
        }

        // Get the results
        $donations = $query->latest()->get();

        // Return the new view
        return view('admin.donations', compact('donations', 'search'));
    }


    public function users(Request $request)
    {
        //  Grab the search term
        $search = $request->input('search');

        // Start a query on the User model
        $query = User::query();

        //  Apply the search filter if the admin typed something
        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                // Search by exact ID, or partial name/email
                $q->where('id', $search)
                  ->orWhere('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        // Get the results, newest users first
        $users = $query->latest()->get();

        //  Return the users view
        return view('admin.users', compact('users', 'search'));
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

    
    public function refund(Request $request, $donation_id)
    {
        //  Find the donation record
        $donation = Donation::findOrFail($donation_id);
        
        // Calculate the exact remaining balance eligible for refund
        $remaining_balance = $donation->amount - $donation->refunded_amount;

        //  Validate the form data, enforcing the max amount based on the remaining balance!
        $request->validate([
            'refund_amount' => 'required|numeric|min:1|max:' . $remaining_balance,
            'refund_reason' => 'required|string|min:5|max:1000'
        ]);

        //  Rule Enforcement: Max 2 partial refunds
        if ($donation->refund_count >= 2) {
            return back()->with('error', 'Maximum of 2 refunds allowed per donation.');
        }

        //  Create the permanent receipt in the Refunds Ledger
        Refund::create([
            'donation_id' => $donation->id,
            'campaign_id' => $donation->campaign_id,
            'donor_email' => $donation->donor_email, // Saved from Step 2!
            'total_donation_amount' => $donation->amount,
            'refund_amount' => $request->refund_amount,
            'refund_reason' => $request->refund_reason,
            'payment_response' => $donation->payment_response, // Great for auditing later
        ]);

        // Update the original Donation tracker
        $donation->refunded_amount += $request->refund_amount;
        $donation->refund_count += 1;

        //  Status Check: If they refunded all the money, change status to 3 (Fully Refunded)
        // If there is still money left, it stays at 1 (Paid)
        if ($donation->refunded_amount >= $donation->amount) {
            $donation->payment_status = 3; 
        }

        $donation->save();

        return back()->with('success', 'Refund processed successfully.');
    }
}