@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white text-center p-3 shadow-sm">
            <h3>{{ $totalDonors }}</h3>
            <p class="mb-0">Total Donors</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark text-center p-3 shadow-sm">
            <h3>{{ $pendingVerifications }}</h3>
            <p class="mb-0">Pending Verification</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white text-center p-3 shadow-sm">
            <h3>{{ $totalAssisted }}</h3>
            <p class="mb-0">Total Assisted</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white text-center p-3 shadow-sm">
            <h3>{{ $newRegistrations }}</h3>
            <p class="mb-0">New This Month</p>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Donor Management</h5>
        <form method="GET" action="{{ route('admin.dashboard') }}" class="d-flex">
            <input type="text" name="search" class="form-control form-control-sm me-2" placeholder="Search by name, phone..." value="{{ request('search') }}">
            <button class="btn btn-sm btn-outline-secondary" type="submit">Search</button>
            @if(request('search'))
                <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-link text-danger text-decoration-none">Clear</a>
            @endif
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Blood Group</th>
                        <th>Phone</th>
                        <th>Location</th>
                        <th>Last Donated</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($donors as $donor)
                        <tr>
                            <td>{{ $donor->name }}</td>
                            <td><span class="badge bg-danger">{{ $donor->blood_group }}</span></td>
                            <td>{{ $donor->phone }}</td>
                            <td>
                                @if($donor->location)
                                    {{ $donor->location->name }} ({{ $donor->location->type }})
                                @else
                                    N/A
                                @endif
                            </td>
                            <td>{{ $donor->last_donated_at ? \Carbon\Carbon::parse($donor->last_donated_at)->diffForHumans() : 'Never' }}</td>
                            <td>
                                @if($donor->status)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('admin.donor.toggle', $donor) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm {{ $donor->status ? 'btn-outline-warning' : 'btn-outline-success' }}">
                                        {{ $donor->status ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>
                                <form action="{{ route('admin.donor.delete', $donor) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this donor forever?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No donors found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white">
        {{ $donors->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
