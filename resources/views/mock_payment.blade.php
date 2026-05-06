@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="card-header py-4 bg-dark text-white text-center border-0">
                        <h3 class="mb-0 fw-bold text-uppercase">{{ $provider }} Sandbox</h3>
                        <p class="mb-0 small opacity-75">Secure Mock Payment Gateway</p>
                    </div>
                    <div class="card-body p-5 text-center">
                        <div class="mb-4">
                            <h1 class="display-4 fw-bold text-danger">৳{{ $amount }}</h1>
                            <p class="text-muted">Transaction ID: <span class="fw-bold">{{ $trxID }}</span></p>
                        </div>

                        <div class="alert alert-warning small border-0 py-2">
                            <i class="fas fa-info-circle me-2"></i> এটি একটি মক পেমেন্ট গেটওয়ে। আপনি শুধু "পেমেন্ট সফল করুন"
                            বাটনে ক্লিক করে ফ্লো-টি টেস্ট করতে পারেন।
                        </div>

                        <form action="{{ route('payment.success') }}" method="GET" class="d-grid gap-3 mt-4">
                            <input type="hidden" name="transaction_id" value="{{ $trxID }}">
                            <button type="submit" class="btn btn-success btn-lg py-3 fw-bold rounded-pill shadow">
                                <i class="fas fa-check-circle me-2"></i> পেমেন্ট সফল করুন
                            </button>
                        </form>

                        <form action="{{ route('payment.fail') }}" method="GET" class="d-grid mt-2">
                            <input type="hidden" name="transaction_id" value="{{ $trxID }}">
                            <button type="submit" class="btn btn-link text-muted text-decoration-none">পেমেন্ট বাতিল
                                করুন</button>
                        </form>
                    </div>
                    <div class="card-footer bg-light border-0 text-center py-3">
                        <small class="text-muted">&copy; {{ date('Y') }} BloodSync - Developer Mode</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
