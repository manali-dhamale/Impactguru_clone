<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donate to {{ $campaign->title }}</title>
</head>
<body style="font-family: sans-serif; padding: 20px; max-width: 500px; margin: 0 auto;">

    <div style="text-align: center; margin-bottom: 20px;">
        <h2>You are supporting:</h2>
        <h3 style="color: #0da2e3;">{{ $campaign->title }}</h3>
    </div>

    <form method="POST" action="{{ route('donate.store', $campaign->id) }}" style="background: #f9f9f9; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        @csrf

        <div style="margin-bottom: 15px;">
            <label>Donation Amount (₹):</label><br>
            <input type="number" name="amount" required min="10" placeholder="e.g. 1000" style="width: 100%; padding: 10px; margin-top: 5px;">
        </div>

        <div style="margin-bottom: 20px;">
            <label>Your Name (Optional):</label><br>
            <input type="text" name="donor_name" placeholder="Leave blank to donate anonymously" style="width: 100%; padding: 10px; margin-top: 5px;">
        </div>

        

        <div style="margin-top: 15px;">
            <label style="display: block; margin-bottom: 5px; font-weight: bold;">Email Address *</label>
            <input type="email" name="donor_email" required placeholder="Enter your email for the receipt" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <button type="submit" style="width: 100%; padding: 12px; background: #ff8502; color: white; border: none; font-size: 16px; font-weight: bold; border-radius: 5px; cursor: pointer;">
            Complete Donation
        </button>
        
        <div style="text-align: center; margin-top: 15px;">
            <a href="{{ route('campaign.show', $campaign->id) }}" style="color: #555; text-decoration: none; font-size: 14px;">Cancel and go back</a>
        </div>
    </form>

</body>
</html>