<div style="padding: 20px;">
    <h2>Donations for: {{ $campaign->title }}</h2>
    <a href="{{ route('admin.dashboard') }}">Back to Admin Dashboard</a>
    
    <table border="1" width="100%" cellpadding="10" style="border-collapse: collapse; text-align: left; margin-top: 20px;">
        <tr style="background: #f4f4f4;">
            <th>Donation ID</th>
            <th>Donor Name</th>
            <th>Amount</th>
            
            <th>Status</th>
            <th>Admin Action</th>
        </tr>
        @foreach($donations as $donation)
        <tr>
            <td>{{ $donation->id }}</td>
            <td>{{ $donation->donor_name }}</td>
            <td>₹{{ $donation->amount }}</td>

            
            <td style="color: {{ $donation->payment_status == 3 ? 'red' : 'green' }}; font-weight: bold;">
                @if($donation->payment_status == 1)
                    PAID
                @elseif($donation->payment_status == 3)
                    REFUNDED
                @else
                    PENDING
                @endif
            </td>
            
            <td>
                @if($donation->payment_status == 1)
                    <form method="POST" action="{{ route('admin.refund', $donation->id) }}">
                        @csrf
                        <button type="submit" style="background: red; color: white; padding: 5px 10px; border: none; cursor: pointer; border-radius: 4px;">
                            Process Refund
                        </button>
                    </form>
                @else
                    <span style="color: #777;">No Action Available</span>
                @endif
            </td>
        </tr>
        @endforeach
    </table>
</div>