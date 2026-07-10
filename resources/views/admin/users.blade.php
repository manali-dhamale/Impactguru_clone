@extends('admin.layout')

@section('content')
    <h2 style="margin-top: 0; color: #2c3e50;">Users Management</h2>
    
    <div class="card" style="margin-bottom: 20px; padding: 15px;">
        <form method="GET" action="{{ route('admin.users') }}" style="display: flex; gap: 10px; align-items: center;">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search by name, email, or user ID..." style="flex-grow: 1; padding: 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 0.95em;">
            
            <button type="submit" class="btn-primary" style="border: none; padding: 10px 20px; cursor: pointer; font-size: 0.95em; border-radius: 4px;">
                Search
            </button>

            @if(!empty($search))
                <a href="{{ route('admin.users') }}" style="background: #6c757d; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; font-size: 0.95em;">
                    Clear Filter
                </a>
            @endif
        </form>
    </div>

    <div class="card">
        <table>
            <tr>
                <th>User ID</th>
                <th>Full Name</th>
                <th>Email Address</th>
                <th>Role</th>
                <th>Joined Date</th>
            </tr>
            @forelse($users as $user)
            <tr>
                <td><strong>#{{ $user->id }}</strong></td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                
                <td>
                    @if($user->is_admin == 1)
                        <span style="background: #2c3e50; color: white; padding: 4px 8px; border-radius: 4px; font-size: 0.85em; font-weight: bold;">ADMIN</span>
                    @else
                        <span style="background: #ecf0f1; color: #7f8c8d; padding: 4px 8px; border-radius: 4px; font-size: 0.85em;">USER</span>
                    @endif
                </td>
                
                <td style="color: #555;">{{ $user->created_at->format('M d, Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; color: #777; padding: 30px;">
                    No users found matching your search.
                </td>
            </tr>
            @endforelse
        </table>
    </div>
@endsection