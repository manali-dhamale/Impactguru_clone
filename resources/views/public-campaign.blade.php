<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @if($campaign)
    <title>{{ $campaign->title }} - ImpactGuru</title>
    
    @else
    <title>ImpactGuru</title>
    <div style="text-align: center; padding: 50px;">
        <h2>No campaigns available right now!</h2>
        <a href="{{ route('campaign.create') }}">Start the first one</a>
    </div>
@endif
    <link rel="icon" type="image/x-icon" href="{{ asset('images/icon.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

    
    <nav class="navbar">
        <a href="/" class="logo"><img src="{{ asset('images/impactguruLogo.png') }}" alt="ImpactGuru"></a>
        
        <div class="menu-toggle" id="mobile-menu">
            <i class="fa-solid fa-bars"></i>
        </div>

        <div class="nav-menu" id="nav-menu">
            <div class="search-container">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" class="search" placeholder="Search">
            </div>
            
            <!-- This route is protected, so guests clicking it will be asked to log in first! -->
            <a href="{{ route('campaign.create') }}" class="link">Start a free fundraiser</a>
            <a href="#" class="link">How it works</a>
            <a href="#" class="link">Browse Fundraisers</a>
            <button class="help-btn" id="help-trigger">Help {{ $campaign->patient_name }}</button>
            
            <div class="nav-right-icons">
                <div class="dropdown profile-dropdown">
                    <a href="#" class="dropdown-trigger">
                        <i class="fa-solid fa-circle-user"></i>
                        @auth
                            <span style="margin-left:5px; font-weight:bold;">{{ Auth::user()->name }}</span>
                        @else
                            <span style="margin-left:5px; font-weight:bold;">Guest</span>
                        @endauth
                        <i class="fa-solid fa-angle-down arrow-icon"></i>
                    </a>
                    
                    <!-- GUEST/USER DROPDOWN LOGIC -->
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
                        <a href="#" class="dropdown-item" data-currency="GBP"><i class="fa-solid fa-sterling-sign"></i> GBP</a>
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

    <!-- CAMPAIGN BODY -->
    <div class="container">
        <h1 class="campaign-title">{{ $campaign->title }}</h1>
        
        <div class="main-grid">
            <div class="left-column">
                <div class="card">
                    <img src="{{ asset('storage/' . $campaign->banner_image) }}" alt="Campaign Image" style="width: 100%; border-radius: 8px;">
                    
                    <div class="meta-info-section">
                        <div>
                            <h3>GALLERY (3)</h3>
                            <div class="gallery-thumbs">
                                <img src="{{ asset('images/img1.png') }}" alt="Thumb">   
                                <img src="{{ asset('images/img1.png') }}" alt="Thumb">
                                <img src="{{ asset('images/img1.png') }}" alt="Thumb">
                            </div>
                            
                            <div class="info-profile">
                                <h4>Campaigner Details <i class="fa-solid fa-circle-check" style="color: #0da2e3;"></i></h4>
                                <p style="font-weight: bold; margin-top:5px;">{{ $campaign->user->name }}</p>
                                <p><i class="fa-solid fa-location-dot"></i> Maharashtra, India</p>
                            </div>
                        </div>
                        
                        <div style="text-align: right; margin-bottom: 10px;">
                            <strong id="share-counter-display" style="color: #4267B2;">
                                <i class="fa-solid fa-share-nodes"></i> 0 SHARES
                            </strong>
                        </div>
                            
                        <div class="info-profile" style="border-top: none; padding-top: 0; margin-top: 0;">
                            <h4>Beneficiary Details <i class="fa-solid fa-circle-check" style="color: #0da2e3;"></i></h4>
                            <p style="font-weight: bold; margin-top:5px;">{{ $campaign->patient_name }}</p>
                            <p><small>Patient</small></p>
                            <p style="margin-top: 8px;"><i class="fa-solid fa-hospital"></i> Patient Hospitalized at:</p>
                            <p><strong>City Hospital</strong></p>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h3 style="margin-bottom: 10px; border-bottom: 2px solid #eee; padding-bottom: 8px;">Latest Update</h3>
                    
                    <p style="font-size: 12px; color: #777; margin-bottom: 15px;">
                       <i class="fa-solid fa-clock"></i> Last Updated: {{ $campaign->updated_at->format('d M Y, h:i A') }}
                    </p>
                    <p><strong>Dear Donors,</strong></p>
                    <p style="margin-top: 5px; line-height: 1.6; white-space: pre-line;">{{ $campaign->story }}</p>
                    <button class="help-btn" style="display:block; margin: 15px auto 0 auto; background: #555;">Read More</button>
                </div>
            </div>

            <div class="right-column">
               <div class="donation-box">
                    <div class="progress-container">
                        <div class="custom-progress-bar">
                            <div class="progress-fill" style="width:{{$displayPercentage}} ; min-width: 5px; height: 100%; background-color: #ff8502; border-radius: 30px;"></div>
                        </div>
                        <p style="font-size: 14px; margin-top: 8px;"><strong>{{$displayPercentage}}% funded</strong> in 21 days</p>
                    </div>
                    
                    <div class="amount-raised-status" style="margin-top: 15px;">
                        <h4 style="margin: 0; font-size: 18px;">
                            <span>₹ {{number_format($totalRaised)}} Raised</span> 
                            <br>
                            <span style="font-size: 14px; color: #666; font-weight: normal;">of ₹ {{ number_format($campaign->target_amount) }}</span> 
                        </h4>
                    </div>
                    
                    <p style="font-size: 13px; color: #555; margin-top: 10px;">
                        <i class="fa-solid fa-circle-info" style="color:#0da2e3;"></i> Funds will be transferred directly for patient's treatment.
                    </p>
                    
                    <a href="{{ route('donate.create', $campaign->id) }}" class="btn-donate" id="main-donate-btn">
                        DONATE NOW
                        <span>(INDIAN TAX BENEFITS AVAILABLE)</span>
                    </a>
                    
                    <p style="text-align: center; font-size: 13px; margin-bottom: 8px; font-weight: bold; color: #d32f2f;">
                        Every social media share can bring ₹5,000
                    </p>
                    
                    <button type="button" onclick="openShareModal()" style="cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px; width: 100%; padding: 12px; background: #0da2e3; color: white; border: none; border-radius: 25px; font-weight: bold; font-size: 16px; margin-bottom: 15px;">
                        <i class="fa-solid fa-share-nodes"></i> SHARE THIS CAMPAIGN
                    </button>
                    
                    <hr style="margin: 20px 0; border: 0; border-top: 1px solid #eee;">
                    
                    <div class="qr-box">
                        <h4>Donate via Paytm / GPay / PhonePe</h4>
                        <img src="{{ asset('images/img3.png') }}" alt="UPI QR Code">
                        <p>Donations made through this fundraiser and UPI ID will be securely deposited into Impact Guru’s bank account for the patient’s treatment.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bottom-banner">
        <a href="{{ route('campaign.create') }}" class="btn-footer">Start A Fundraiser</a>
    </div>

</body>
</html>