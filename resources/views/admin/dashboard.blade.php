<h2 style="padding: 20px;">Admin Dashboard: All Campaigns</h2>
<table border="1" width="100%" cellpadding="10" style="border-collapse: collapse; text-align: left;">
    <tr style="background: #f4f4f4;">
        <th>ID</th>
        <th>Campaign Title</th>
        <th>Creator Name</th>
        <th>Target</th>
        <th>Total Raised</th>
        <th>Action</th>
    </tr>
    @foreach($campaigns as $campaign)
    <tr>
        <td>{{ $campaign->id }}</td>
        <td>{{ $campaign->title }}</td>
        <td>{{ $campaign->user->name }}</td> <td>₹{{ $campaign->target_amount }}</td>

        <td style="font-weight: bold; color: #28a745;"> 
                ₹{{ $campaign->donations()->where('payment_status', 1)->sum('amount') }}
        </td>
            
        <td>
            <a href="{{ route('admin.campaign.show', $campaign->id) }}" style="color: blue;">View Details & Donations</a>
        </td>
    </tr>
    @endforeach
</table>