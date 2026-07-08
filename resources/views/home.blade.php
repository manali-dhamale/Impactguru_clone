<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ImpactGuru - Crowdfunding Platform</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('images/icon.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body style="background-color: #f5f5f5;">

    <!-- FULL NAVBAR (Exact same as your public campaign page) -->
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
            
            <a href="{{ route('campaign.create') }}" class="link">Start a free fundraiser</a>
            <a href="#" class="link">How it works</a>
            <a href="#" class="link">Browse Fundraisers</a>
            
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
                    
                    <div class="dropdown-menu">
                        @auth
                            <form method="POST" action="{{ route('logout') }}" style="display: block;">
                                @csrf
                                <button type="submit" class="dropdown-item" style="width: 100%; text-align: left; background: none; border: none; cursor: pointer;">
                                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                                </button>
                            </form>
                        @else
                            <!-- IF THEY ARE LOGGED OUT, THESE LINKS APPEAR -->
                            <a href="{{ route('login') }}" class="dropdown-item"><i class="fa-solid fa-right-to-bracket"></i> Login</a>
                            <a href="{{ route('register') }}" class="dropdown-item"><i class="fa-solid fa-user-plus"></i> Sign up</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- A simple hero section for the homepage -->
    <div style="text-align: center; padding: 100px 20px;">
        <h1 style="font-size: 3rem; color: #333; margin-bottom: 20px;">Raise Funds for Medical Emergencies</h1>
        <p style="font-size: 1.2rem; color: #666; margin-bottom: 40px;">Zero Platform Fees. Instant Withdrawals.</p>
        <a href="{{ route('campaign.create') }}" style="background: #0da2e3; color: white; padding: 15px 30px; border-radius: 30px; text-decoration: none; font-size: 1.2rem; font-weight: bold;">Start a Free Fundraiser</a>
    </div>

</body>
</html>