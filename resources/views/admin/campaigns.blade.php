@extends('admin.layout')

@section('content')
    <h2 style="margin-top: 0; color: #2c3e50;">All Campaigns</h2>
    
    <div class="card" style="margin-bottom: 20px; padding: 15px;">
        <form method="GET" action="{{ route('admin.campaigns') }}" style="display: flex; gap: 10px; align-items: center;">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search by name, email, user ID, or campaign title..." style="flex-grow: 1; padding: 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 0.95em;">
            
            <button type="submit" class="btn-primary" style="border: none; padding: 10px 20px; cursor: pointer; font-size: 0.95em; border-radius: 4px;">
                Search
            </button>

            @if(!empty($search))
                <a href="{{ route('admin.campaigns') }}" style="background: #6c757d; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; font-size: 0.95em;">
                    Clear Filter
                </a>
            @endif
        </form>
    </div>

    <div class="card">
        <table>
            <tr>
                <th>ID</th>
                <th>Campaign Title</th>
                <th>Creator Name</th>
                <th>Target</th>
                <th>Total Raised</th>
                <th>Action</th>
            </tr>
            @forelse($campaigns as $campaign)
            <tr>
                <td>{{ $campaign->id }}</td>
                <td>{{ $campaign->title }}</td>
                <td>{{ $campaign->user->name }}</td>
                <td>₹{{ $campaign->target_amount }}</td>
                <td style="font-weight: bold; color: #28a745;">
                    ₹{{ $campaign->donations()->where('payment_status', 1)->sum('amount') }}
                </td>
                <td>
                    <a href="{{ route('admin.campaign.show', $campaign->id) }}" class="btn-primary">View Details</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; color: #777; padding: 30px;">
                    No records found matching your search.
                </td>
            </tr>
            @endforelse
        </table>
    </div>
@endsection