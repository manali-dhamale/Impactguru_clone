@extends('admin.layout')

@section('content')
    <h2 style="margin-top: 0; color: #2c3e50;">Platform Analytics Overview</h2>
    
    <p style="color: #666; margin-bottom: 30px;">Welcome back, Admin. Here is a summary of the platform's current performance.</p>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px;">
        
        <div class="card" style="border-left: 5px solid #3498db;">
            <h4 style="margin: 0; color: #7f8c8d; text-transform: uppercase; font-size: 0.85rem;">Total Registered Users</h4>
            <div style="font-size: 2.5rem; font-weight: bold; color: #2c3e50; margin-top: 10px;">
                {{ $totalUsers }}
            </div>
        </div>

        <div class="card" style="border-left: 5px solid #9b59b6;">
            <h4 style="margin: 0; color: #7f8c8d; text-transform: uppercase; font-size: 0.85rem;">Total Campaigns</h4>
            <div style="font-size: 2.5rem; font-weight: bold; color: #2c3e50; margin-top: 10px;">
                {{ $totalCampaigns }}
            </div>
        </div>

        <div class="card" style="border-left: 5px solid #2ecc71;">
            <h4 style="margin: 0; color: #7f8c8d; text-transform: uppercase; font-size: 0.85rem;">Successful Donations</h4>
            <div style="font-size: 2.5rem; font-weight: bold; color: #2ecc71; margin-top: 10px;">
                ₹{{ number_format($totalFundsRaised) }}
            </div>
            <div style="font-size: 0.9rem; color: #95a5a6; margin-top: 5px;">From {{ $totalDonationsCount }} contributions</div>
        </div>

        <div class="card" style="border-left: 5px solid #e74c3c;">
            <h4 style="margin: 0; color: #7f8c8d; text-transform: uppercase; font-size: 0.85rem;">Total Refunded</h4>
            <div style="font-size: 2.5rem; font-weight: bold; color: #e74c3c; margin-top: 10px;">
                ₹{{ number_format($totalFundsRefunded) }}
            </div>
            <div style="font-size: 0.9rem; color: #95a5a6; margin-top: 5px;">Across {{ $totalRefundsCount }} refunds</div>
        </div>

    </div>
@endsection