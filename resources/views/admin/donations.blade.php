@extends('admin.layout') 

@section('content')   
    <h2 style="margin-top: 0; color: #2c3e50;">All Platform Donations</h2>
    
    <div class="card" style="margin-bottom: 20px; padding: 15px;">
        <form method="GET" action="{{ route('admin.donations') }}" style="display: flex; gap: 10px; align-items: center;">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search by donor name, donation ID, or campaign title..." style="flex-grow: 1; padding: 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 0.95em;">
            
            <button type="submit" class="btn-primary" style="border: none; padding: 10px 20px; cursor: pointer; font-size: 0.95em; border-radius: 4px;">
                Search
            </button>

            @if(!empty($search))
                <a href="{{ route('admin.donations') }}" style="background: #6c757d; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; font-size: 0.95em;">
                    Clear Filter
                </a>
            @endif
        </form>
    </div>

    <div class="card">
        <table>
            <tr>
                <th>ID & Donor</th>
                <th>Campaign Title</th>
                <th>Amount & Method</th>
                <th>Status</th>
                <th>Admin Action</th>
            </tr>
            @forelse($donations as $donation)
            <tr>
                <td>
                    <strong>{{ $donation->id }}</strong><br>
                    {{ $donation->donor_name }}
                </td>
                
                <td>{{ $donation->campaign->title }}</td>
                
                <td>
                    <strong>₹{{ $donation->amount }}</strong><br>
                    <span style="font-size: 0.85em; color: #555;">Method: {{ strtoupper($donation->payment_method ?? 'N/A') }}</span>
                    
                    @if($donation->payment_response)
                        <details style="font-size: 0.8em; margin-top: 5px; cursor: pointer; color: #0da2e3;">
                            <summary>View Gateway Data</summary>
                            <div style="background: #f4f4f4; padding: 5px; margin-top: 5px; max-width: 200px; overflow-x: auto;">
                                {{ $donation->payment_response }}
                            </div>
                        </details>
                    @endif
                </td>
                
                <td style="font-weight: bold; color: {{ $donation->payment_status == 3 ? 'red' : ($donation->payment_status == 1 ? 'green' : 'orange') }};">
                    @if($donation->payment_status == 1) PAID
                    @elseif($donation->payment_status == 3) REFUNDED  
                    @else PENDING
                    @endif
                </td>
                
                

                <!-- The Advanced Refund Form -->
                <td>
                    <!-- Calculate remaining balance -->
                    @php $remaining = $donation->amount - $donation->refunded_amount; @endphp

                    <!-- Show the form ONLY if they haven't maxed out refunds AND money is left -->
                    @if($donation->payment_status == 1 && $donation->refund_count < 2 && $remaining > 0)
                        <form method="POST" action="{{ route('admin.refund', $donation->id) }}" style="display: flex; flex-direction: column; gap: 8px; max-width: 200px;">
                            @csrf
                            
                            <small style="color: #666; font-weight: bold;">Eligible for Refund: ₹{{ $remaining }}</small>
                            
                            <input type="number" name="refund_amount" max="{{ $remaining }}" required placeholder="Amount to refund" style="padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                            
                            <textarea name="refund_reason" required placeholder="Reason for refund?" style="padding: 8px; border: 1px solid #ccc; border-radius: 4px; height: 35px;"></textarea>
                            
                            <button type="submit" style="background: #e74c3c; color: white; padding: 8px; border: none; cursor: pointer; border-radius: 4px;">
                                Process Refund
                            </button>
                        </form>
                    @endif

                    <!-- Refund Audit Trail Tracker (Shows up if a refund has happened) -->
                    @if($donation->refund_count > 0)
                        <div style="margin-top: 10px; font-size: 0.85em; color: #d35400; background: #fdebd0; padding: 8px; border-radius: 4px; max-width: 200px;">
                            <strong>Total Refunded:</strong> ₹{{ $donation->refunded_amount }}<br>
                            <strong>Times Refunded:</strong> {{ $donation->refund_count }} / 2
                        </div>
                    @endif

                    <!-- Status Badge -->
                    @if($donation->payment_status == 3 || $remaining <= 0)
                        <div style="margin-top: 10px; color: #c0392b; font-weight: bold;">
                            FULLY REFUNDED
                        </div>
                    @elseif($donation->refund_count >= 2)
                        <div style="margin-top: 10px; color: #7f8c8d; font-size: 0.85em;">
                            Max Refund Limit Reached
                        </div>
                    @endif
                </td>

            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; color: #777; padding: 30px;">
                    No donations found matching your search.
                </td>
            </tr>
            @endforelse
        </table>
    </div>
@endsection