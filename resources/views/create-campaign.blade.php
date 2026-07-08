<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Start a Fundraiser - ImpactGuru</title>
</head>
<body style="font-family: sans-serif; padding: 20px; max-width: 600px; margin: 0 auto;">

    <h2>Start a Free Fundraiser</h2>

    <!-- Display errors if validation fails -->
    @if ($errors->any())
        <div style="color: red; margin-bottom: 15px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- IMPORTANT: enctype="multipart/form-data" allows file uploads -->
    <form method="POST" action="{{ route('campaign.store') }}" enctype="multipart/form-data">
        @csrf

        <div style="margin-bottom: 15px;">
            <label>Campaign Title:</label><br>
            <input type="text" name="title" required style="width: 100%; padding: 8px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label>Patient Name:</label><br>
            <input type="text" name="patient_name" required style="width: 100%; padding: 8px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label>Target Amount (₹):</label><br>
            <input type="number" name="target_amount" required style="width: 100%; padding: 8px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label>The Story / Description:</label><br>
            <textarea name="story" rows="6" required style="width: 100%; padding: 8px;"></textarea>
        </div>

        <div style="margin-bottom: 20px;">
            <label>Upload Banner Image:</label><br>
            <input type="file" name="banner_image" required>
        </div>

        <button type="submit" style="padding: 10px 20px; background: #0da2e3; color: white; border: none; cursor: pointer; border-radius: 5px;">
            Launch Fundraiser
        </button>
    </form>

</body>
</html>