<?php

use Illuminate\Support\Facades\Route;
use App\Models\Campaign;

Route::get('/', function () {
    $featuredCampaign = Campaign::latest()->first();

    
    $totalRaised = 0;
    $displayPercentage = 0;

    if ($featuredCampaign) {
       $totalRaised = $featuredCampaign->donations()->where('payment_status', 1)->sum('amount');
        
        if ($featuredCampaign->target_amount > 0) {
            $percentage = ($totalRaised / $featuredCampaign->target_amount) * 100;
            $displayPercentage = $percentage > 100 ? 100 : round($percentage);
        }
    }

    return view('public-campaign', [
        'campaign' => $featuredCampaign,
        'totalRaised' => $totalRaised,
        'displayPercentage' => $displayPercentage
    ]);
})->name('home');


use App\Http\Controllers\AuthController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\DonationController;




// Campaign Routes (Protected by Auth Middleware)
Route::get('/campaign/create', [CampaignController::class, 'create'])->middleware('auth')->name('campaign.create');
Route::post('/campaign/store', [CampaignController::class, 'store'])->middleware('auth')->name('campaign.store');

// Public Route - Anyone can visit this! (Notice there is no middleware('auth') here)
Route::get('/campaign/{id}', [CampaignController::class, 'show'])->name('campaign.show');

// Routes for Registration (Signup)
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// Routes for Login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Route for Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// dashboard route
Route::get('/dashboard',function(){
   $campaign = Campaign::where('user_id',Auth::id())->latest()->first();

   return view('dashboard', [
    'campaign'=>$campaign
   ]);

})->middleware('auth')->name('dashboard');



// Donation Routes (Public)
Route::get('/campaign/{id}/donate', [DonationController::class, 'create'])->name('donate.create');
Route::post('/campaign/{id}/donate', [DonationController::class, 'store'])->name('donate.store');


Route::get('/donation/success/{id}', [DonationController::class, 'success'])->name('donate.success');


Route::post('/donate/verify', [App\Http\Controllers\DonationController::class, 'verify'])->name('donate.verify');

// The POST route for when the modal is dismissed (triggered by fetch)
Route::post('/donate/failed', [DonationController::class, 'failed'])->name('donate.failed');

// The GET route for when verification fails (redirect from the verify method)
Route::get('/donate/error/{id}', [DonationController::class, 'failed'])->name('donate.error');


use App\Http\Controllers\AdminController;
use App\Http\Middleware\AdminMiddleware;

// ADMIN ROUTES Group (Protected by Auth AND Admin Bouncer)
Route::middleware(['auth', AdminMiddleware::class])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');

    Route::get('/admin/campaigns', [AdminController::class, 'campaigns'])->name('admin.campaigns');
    Route::get('/admin/donations', [AdminController::class, 'donations'])->name('admin.donations');
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');

    Route::get('/admin/campaign/{id}', [AdminController::class, 'show'])->name('admin.campaign.show');
    Route::post('/admin/donation/{id}/refund', [AdminController::class, 'refund'])->name('admin.refund');
});