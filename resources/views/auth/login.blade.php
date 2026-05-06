@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5 mt-5">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-danger text-white text-center">
                <h4 class="mb-0">Welcome Back</h4>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-danger w-100 fw-bold">Secure Login</button>
                </form>
            </div>
            <div class="card-footer bg-white text-center text-muted">
                Don't have an account? <a href="{{ route('register') }}" class="text-danger text-decoration-none">Become a Donor</a>
            </div>
        </div>
    </div>
</div>
@endsection
