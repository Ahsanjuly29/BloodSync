@extends('layouts.app')

@section('title', 'অফলাইন')

@section('content')
    <div class="container text-center py-5 mt-5">
        <i class="fas fa-wifi fa-4x text-muted mb-4"></i>
        <h2 class="fw-bold text-dark">আপনি এখন অফলাইনে আছেন</h2>
        <p class="text-muted lead mb-4">অনুগ্রহ করে আপনার ইন্টারনেট সংযোগ চেক করুন এবং পুনরায় চেষ্টা করুন। -এর সাথেই থাকুন!
        </p>
        <a href="{{ url('/') }}" class="btn btn-danger rounded-pill px-4 fw-bold">পুনরায় চেষ্টা করুন</a>
    </div>
@endsection
