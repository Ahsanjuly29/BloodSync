@extends('layouts.app')

@section('title', 'Admin - Reports')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-danger text-white">
        <h5 class="mb-0">User Reports</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Reported User</th>
                        <th>Reporter</th>
                        <th>Reason</th>
                        <th>Details</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $report)
                        <tr>
                            <td>{{ $report->created_at->format('d M, Y') }}</td>
                            <td>{{ $report->reportedUser ? $report->reportedUser->name : 'Unknown' }}</td>
                            <td>{{ $report->reporter ? $report->reporter->name : 'Guest' }}</td>
                            <td><span class="badge bg-warning text-dark">{{ $report->reason }}</span></td>
                            <td>{{ $report->details ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $report->status == 'pending' ? 'bg-secondary' : 'bg-success' }}">{{ ucfirst($report->status) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No reports found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white">
        {{ $reports->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
