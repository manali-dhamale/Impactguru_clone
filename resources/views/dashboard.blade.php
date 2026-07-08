<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ImpactGuru Dashboard</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('images/icon.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

    <nav class="navbar">
        <a href="#" class="logo"><img src="{{ asset('images/impactguruLogo.png') }}" alt="ImpactGuru"></a>
        
        <div class="menu-toggle" id="mobile-menu">
            <i class="fa-solid fa-bars"></i>
        </div>

        <div class="nav-menu" id="nav-menu">
            <div class="search-container">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" class="search" placeholder="Search">
            </div>
            
            <a href="{{ route('campaign.create') }}" class="link">Start a free fundraiser</a>
            <a href="#" class="link">How it works</a>
            <a href="#" class="link">Browse Fundraisers</a>
            <button class="help-btn" id="help-trigger">Help {{ $campaign ? $campaign->patient_name : 'a Patient' }}</button>
            
            <div class="nav-right-icons">
                <div class="dropdown profile-dropdown">
                    <a href="#" class="dropdown-trigger">
                        <i class="fa-solid fa-circle-user"></i>
                        @auth
                            <span style="margin-left:5px; font-weight:bold;">{{ Auth::user()->name }}</span>
                        @endauth
                        <i class="fa-solid fa-angle-down arrow-icon"></i>
                    </a>
                    <div class="dropdown-menu">
                        @auth
                            <form method="POST" action="{{ route('logout') }}" style="display: block;">
                                @csrf
                                <button type="submit" class="dropdown-item" style="width: 100%; text-align: left; background: none; border: none; cursor: pointer;">
                                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="dropdown-item"><i class="fa-solid fa-right-to-bracket"></i> Login</a>
                            <a href="{{ route('register') }}" class="dropdown-item"><i class="fa-solid fa-user-plus"></i> Sign up</a>
                        @endauth
                    </div>
                </div>
                
                <div class="dropdown currency-dropdown">
                    <a href="#" class="dropdown-trigger">
                        <i class="fa-solid fa-indian-rupee-sign"></i> <span id="current-currency">INR</span> <i class="fa-solid fa-angle-down arrow-icon"></i>
                    </a>
                    <div class="dropdown-menu scrollable-menu">
                        <a href="#" class="dropdown-item" data-currency="INR"><i class="fa-solid fa-indian-rupee-sign"></i> INR</a>
                        <a href="#" class="dropdown-item" data-currency="USD"><i class="fa-solid fa-dollar-sign"></i> USD</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    
    <div class="promo-banner">
        <i class="fa-solid fa-gift" style="color: #ffca28; margin-right: 5px;"></i>  
        Get Additional Matching Benefits of up to 15%* on your donations, while funds last. T&C Apply. 
        <a href="#">Know More &gt;</a>
    </div>

    <div class="container">
        <!-- Check if the user actually has a campaign -->
        @if($campaign)
            <h1 class="campaign-title">{{ $campaign->title }}</h1>
            
            <div class="main-grid">
                <div class="left-column">
                    <div class="card">
                        <!-- We use 'storage/' here because of the shortcut link we created! -->
                        <img src="{{ asset('storage/' . $campaign->banner_image) }}" alt="Campaign Image" style="width: 100%; border-radius: 8px;">
                        
                        <div class="meta-info-section">
                            <div>
                                <div class="info-profile">
                                    <h4>Campaigner Details <i class="fa-solid fa-circle-check" style="color: #0da2e3;"></i></h4>
                                    <p style="font-weight: bold; margin-top:5px;">{{ Auth::user()->name }}</p>
                                </div>
                            </div>
                                
                            <div class="info-profile" style="border-top: none; padding-top: 0; margin-top: 0;">
                                <h4>Beneficiary Details <i class="fa-solid fa-circle-check" style="color: #0da2e3;"></i></h4>
                                <p style="font-weight: bold; margin-top:5px;">{{ $campaign->patient_name }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <h3 style="margin-bottom: 10px; border-bottom: 2px solid #eee; padding-bottom: 8px;">The Story</h3>
                        <p style="margin-top: 5px; line-height: 1.6; white-space: pre-line;">{{ $campaign->story }}</p>
                    </div>
                </div>

                <div class="right-column">
                   <div class="donation-box">
                        <div class="amount-raised-status" style="margin-top: 15px;">
                            <h4 style="margin: 0; font-size: 18px;">
                                <span>₹ 0 Raised</span> 
                                <br>
                                <span style="font-size: 14px; color: #666; font-weight: normal;">of ₹ {{ number_format($campaign->target_amount) }}</span> 
                            </h4>
                        </div>
                        
                        <a href="{{ route('donate.create', $campaign->id) }}" class="btn-donate" id="main-donate-btn">
                            DONATE NOW
                            <span>(INDIAN TAX BENEFITS AVAILABLE)</span>
                        </a>
                    </div>
                </div>
            </div>
            
        @else
            <!-- What to show if they haven't created a campaign yet -->
            <div style="text-align: center; padding: 50px; background: white; border-radius: 8px; margin-top: 20px;">
                <h3>You haven't started any fundraisers yet!</h3>
                <p style="color: #666; margin-bottom: 20px;">Create your first campaign to start raising funds.</p>
                <a href="{{ route('campaign.create') }}" class="btn-donate" style="display: inline-block; width: auto; padding: 10px 30px;">Start a Fundraiser Now</a>
            </div>
        @endif
    </div>
</body>
</html>