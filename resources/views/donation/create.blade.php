@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-header bg-danger text-white p-4 rounded-top-4 border-0">
                    <h4 class="mb-0 fw-bold text-center"><i class="fas fa-heart me-2"></i> অনুদান প্রদান করুন</h4>
                    <p class="mb-0 text-center small opacity-75">আপনার সামান্য সাহায্য বাঁচাবে একটি প্রাণ</p>
                </div>
                <div class="card-body p-4">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger rounded-3">{{ session('error') }}</div>
                    @endif

                    <form action="{{ route('donation.store') }}" method="POST" id="donation-form">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">আপনার নাম</label>
                            <input type="text" name="name" class="form-control rounded-3" required placeholder="নাম লিখুন">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">ফোন নম্বর</label>
                            <input type="text" name="phone" class="form-control rounded-3" required placeholder="০১৭১২-XXXXXX">
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">টাকার পরিমাণ</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 rounded-start-3">৳</span>
                                <input type="number" name="amount" class="form-control border-start-0 rounded-end-3" required min="10" placeholder="কমপক্ষে ১০ টাকা">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold d-block mb-3">পেমেন্ট মেথড নির্বাচন করুন</label>
                            <div id="payment-methods-grid" class="row g-3">
                                <!-- Loaded via AJAX -->
                                <div class="col-12 text-center text-muted py-3">লোড হচ্ছে...</div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-danger btn-lg w-100 py-3 fw-bold rounded-3 shadow">
                            <i class="fas fa-donate me-2"></i> পেমেন্ট শুরু করুন
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', async () => {
    const grid = document.getElementById('payment-methods-grid');
    
    try {
        const response = await fetch('/api/payment-methods');
        const methods = await response.json();
        
        if (methods.length > 0) {
            grid.innerHTML = methods.map(m => `
                <div class="col-6">
                    <input type="radio" class="btn-check" name="payment_method" id="method-${m.provider}" value="${m.provider}" required>
                    <label class="btn btn-outline-light border text-dark w-100 p-3 rounded-3 shadow-sm d-flex flex-column align-items-center" for="method-${m.provider}">
                        <span class="fw-bold text-uppercase">${m.provider}</span>
                    </label>
                </div>
            `).join('');
        } else {
            grid.innerHTML = '<div class="col-12 text-center text-danger">কোনো পেমেন্ট মেথড পাওয়া যায়নি</div>';
        }
    } catch (e) {
        grid.innerHTML = '<div class="col-12 text-center text-danger">লোড করতে সমস্যা হয়েছে</div>';
    }
});
</script>

<style>
    .btn-check:checked + label {
        border-color: #dc3545 !important;
        background-color: #fff5f5 !important;
        color: #dc3545 !important;
        box-shadow: 0 0 10px rgba(220, 53, 69, 0.2) !important;
    }
</style>
@endsection
