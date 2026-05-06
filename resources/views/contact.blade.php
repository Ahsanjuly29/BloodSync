@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 mt-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-danger text-white text-center">
                <h4 class="mb-0">যোগাযোগ (Contact)</h4>
            </div>
            <div class="card-body p-4 row">
                <div class="col-md-6 mb-4 mb-md-0">
                    <form action="{{ route('contact.send') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Message</label>
                            <textarea name="message" rows="4" class="form-control" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger w-100 fw-bold">Send Message</button>
                    </form>
                </div>
                <div class="col-md-6">
                    <div class="bg-light p-4 rounded h-100 d-flex flex-column justify-content-center text-center">
                        <h5 class="fw-bold mb-3">Our Office</h5>
                        <p class="text-muted mb-1">123 Charity Lane, Dhaka, BD</p>
                        <p class="text-muted mb-3">Phone: +880 1700 000000</p>
                        
                        <!-- Placeholder for Google Map -->
                        <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded" style="height: 150px;">
                            <span>Google Map Integration</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
