@extends('layouts.app')

@section('title', 'User Dashboard')

@section('content')
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <img src="{{ $user->profile_picture ?? 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=dc3545&color=fff' }}" alt="Profile" class="rounded-circle mb-3" width="100">
                <h4 class="fw-bold">{{ $user->name }}</h4>
                <p class="text-muted mb-1"><span class="badge bg-danger">{{ $user->blood_group }}</span></p>
                <p class="mb-2"><strong>Total Donated:</strong> {{ $totalDonated }} times</p>
                
                @if($isReady)
                    <div class="alert alert-success mt-3 mb-0">You are ready to donate!</div>
                @else
                    <div class="alert alert-warning mt-3 mb-0">Wait 120 days since last donation.</div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <h5 class="mb-0">My Donation History</h5>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Location</th>
                            <th>Days Ago</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($histories as $history)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($history->donated_at)->format('d M, Y') }}</td>
                                <td>{{ $history->location }}</td>
                                <td>{{ \Carbon\Carbon::parse($history->donated_at)->diffForHumans() }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-4 text-muted">No donation history found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
