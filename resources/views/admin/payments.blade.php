@extends('layouts.app')

@section('title', 'Admin - Donations')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">Payment Donations</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Method</th>
                        <th>TrxID</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                        <tr>
                            <td>{{ $payment->created_at->format('d M, Y') }}</td>
                            <td>{{ $payment->name }}</td>
                            <td>{{ $payment->phone }}</td>
                            <td><span class="badge bg-primary">{{ strtoupper($payment->payment_method) }}</span></td>
                            <td>{{ $payment->transaction_id }}</td>
                            <td class="fw-bold">{{ number_format($payment->amount, 2) }} BDT</td>
                            <td>
                                @if($payment->status === 'verified')
                                    <span class="badge bg-success">Verified</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @endif
                            </td>
                            <td>
                                @if($payment->status === 'pending')
                                    <form action="{{ route('admin.payment.verify', $payment) }}" method="POST">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-success">Verify</button>
                                    </form>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">No donations found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white">
        {{ $payments->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
