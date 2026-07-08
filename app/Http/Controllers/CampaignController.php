<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Campaign; // Pull in the Campaign model
use Illuminate\Support\Facades\Auth; // Pull in Auth to get the logged-in user

class CampaignController extends Controller
{
    //  Show the form
    public function create()
    {
      

   return view('create-campaign');
    }

    // 2. Process and save the data
    public function store(Request $request)
    {
        //  Validate the incoming data (make sure it's an actual image)
        $request->validate([
            'title' => 'required|string|max:255',
            'patient_name' => 'required|string|max:255',
            'target_amount' => 'required|numeric|min:1',
            'story' => 'required|string',
            'banner_image' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Max 2MB
        ]);

        // Handle the simple local file upload
        // This saves the file into storage/app/public/campaign_banners
        $imagePath = $request->file('banner_image')->store('campaign_banners', 'public');

        // Save everything to the database
        Campaign::create([
            'user_id' => Auth::id(), // Automatically grab the logged-in user's ID
            'title' => $request->title,
            'patient_name' => $request->patient_name,
            'target_amount' => $request->target_amount,
            'story' => $request->story,
            'banner_image' => $imagePath, // Save the local file path to the DB
        ]);

    
        return redirect('/dashboard');
    }

    // Show a single public campaign
    public function show($id)
    {
        // Find the campaign in the database by its ID. 
        $campaign = Campaign::findOrFail($id);


        $totalRaised = $campaign->donations()->where('payment_status', 'complete')->sum('amount');

        //cal % for progress bar
        $percentage = 0;
        if($campaign->target_amount > 0){
            $percentage = ($totalRaised / $campaign->target_amount) * 100;
        }
        //progress bar
        $displayPercentage = $percentage > 100? 100: round($percentage);

        // Pass the campaign data to the view
        return view('public-campaign', [
            'campaign' => $campaign,
            'totalRaised' => $totalRaised,
            'displayPercentage' => $displayPercentage
        ]);
    }

}