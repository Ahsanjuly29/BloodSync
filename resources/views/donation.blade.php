@extends('layouts.app')

@section('title', 'Make a Donation')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 mt-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-danger text-white text-center">
                <h4 class="mb-0">অনুদান (Donation)</h4>
            </div>
            <div class="card-body p-4">
                <p class="text-muted text-center mb-4">Your donation helps us maintain the platform and support those in critical need of blood.</p>
                
                <form action="{{ route('donation.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Amount (BDT)</label>
                        <input type="number" name="amount" class="form-control" min="10" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Payment Method</label>
                        <select name="payment_method" class="form-select" required>
                            <option value="">Select Method</option>
                            <option value="bkash">bKash (Send Money to 017XXXXXXX)</option>
                            <option value="nagad">Nagad (Send Money to 017XXXXXXX)</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Transaction ID (TrxID)</label>
                        <input type="text" name="transaction_id" class="form-control" required placeholder="e.g. 9AX12B3C">
                    </div>
                    
                    <button type="submit" class="btn btn-danger w-100 fw-bold">Submit Donation Info</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
