@extends('layouts.app')

@section('content')
    <main class="bg-white">
        <!-- 1. Premium Hero Section -->
        <section class="hero-section position-relative overflow-hidden text-white py-5"
            style="background: linear-gradient(135deg, #4b0000 0%, #a80000 100%); min-height: 90vh; display: flex; align-items: center;">
            <div class="container position-relative z-2">
                <div class="row align-items-center">
                    <div class="col-lg-6 mb-5 mb-lg-0 text-center text-lg-start">
                        <span
                            class="badge bg-danger bg-opacity-25 text-white border border-danger border-opacity-50 px-3 py-2 rounded-pill mb-4 animate__animated animate__fadeInDown">
                            <i class="fas fa-heartbeat me-2"></i> মানবতাই পরম ধর্ম
                        </span>
                        <h1 class="display-3 fw-extrabold mb-4 animate__animated animate__fadeInUp"
                            style="letter-spacing: -1px;">
                            আপনার এক ব্যাগ রক্ত <br> <span class="text-warning">একটি নতুন জীবন</span>
                        </h1>
                        <p class="lead mb-5 opacity-75 animate__animated animate__fadeInUp animate__delay-1s">
                            BloodSync - বাংলাদেশের সবচেয়ে নির্ভরযোগ্য এবং দ্রুততম অনলাইন রক্তদাতা প্ল্যাটফর্ম। সরাসরি
                            রক্তদাতার সাথে যোগাযোগ করুন মুহূর্তেই।
                        </p>
                        <div
                            class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-3 animate__animated animate__fadeInUp animate__delay-2s">
                            <a href="{{ route('register') }}"
                                class="btn btn-warning btn-lg px-4 fw-bold rounded-pill shadow-lg">রক্তদাতা হিসেবে যোগ
                                দিন</a>
                            <a href="#emergency-feed" class="btn btn-outline-light btn-lg px-4 rounded-pill">জরুরি রক্ত
                                প্রয়োজন?</a>
                        </div>
                    </div>

                    <div class="col-lg-6 ps-lg-5 animate__animated animate__zoomIn animate__delay-1s">
                        <div class="card border-0 shadow-2xl rounded-4 overflow-hidden bg-white">
                            <div class="card-header bg-danger text-white py-3 border-0">
                                <h5 class="mb-0 fw-bold"><i class="fas fa-search me-2"></i> দ্রুত রক্তদাতা খুঁজুন</h5>
                            </div>
                            <div class="card-body p-4 p-md-5">
                                <form id="main-search-form" action="{{ route('search.index') }}" method="GET"
                                    class="row g-4">
                                    <div class="col-12">
                                        <label class="form-label text-dark fw-bold small">রক্তের গ্রুপ</label>
                                        <select name="blood_group"
                                            class="form-select form-select-lg border-light bg-light rounded-3 select2">
                                            <option value="">সব গ্রুপ</option>
                                            @foreach (['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $g)
                                                <option value="{{ $g }}">{{ $g }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-dark fw-bold small">বিভাগ</label>
                                        <select id="division-id" name="division_id"
                                            class="form-select border-light bg-light rounded-3 select2">
                                            <option value="">বিভাগ</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-dark fw-bold small">জেলা</label>
                                        <select id="district-id" name="district_id"
                                            class="form-select border-light bg-light rounded-3 select2" disabled>
                                            <option value="">জেলা</option>
                                        </select>
                                    </div>
                                    <div class="col-12 mt-4">
                                        <button type="submit"
                                            class="btn btn-danger btn-lg w-100 py-3 fw-bold shadow-lg rounded-3">
                                            <i class="fas fa-search me-2"></i> রক্তদাতা খুঁজুন
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Decoration -->
            <div class="position-absolute top-0 end-0 opacity-10" style="transform: translate(30%, -20%);">
                <i class="fas fa-tint text-white" style="font-size: 40rem;"></i>
            </div>
        </section>

        <!-- 2. Impact Stats Bar -->
        <section class="py-4 bg-light border-bottom">
            <div class="container">
                <div class="row g-4 text-center">
                    <div class="col-md-4">
                        <div class="p-3">
                            <h2 class="fw-bold text-danger mb-0" id="hero-count">0</h2>
                            <p class="text-muted small text-uppercase mb-0">নিবন্ধিত হিরো</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 border-start border-end">
                            <h2 class="fw-bold text-danger mb-0" id="donation-count">0</h2>
                            <p class="text-muted small text-uppercase mb-0">সফল রক্তদান</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3">
                            <h2 class="fw-bold text-danger mb-0">৬৪</h2>
                            <p class="text-muted small text-uppercase mb-0">জেলা কাভারেজ</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. Live Emergency Feed -->
        <section id="emergency-feed" class="py-5">
            <div class="container py-4">
                <div class="row align-items-center mb-4">
                    <div class="col">
                        <h4 class="fw-extrabold text-dark mb-1">জরুরি রক্ত প্রয়োজন <span
                                class="badge bg-danger animate__animated animate__flash animate__infinite ms-2"
                                style="font-size: 0.6rem;">LIVE</span></h4>
                        <p class="text-muted small mb-0">আপনার একটি পদক্ষেপ বাঁচাতে পারে প্রাণ</p>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('search.index') }}"
                            class="btn btn-link text-danger fw-bold text-decoration-none">সবগুলো দেখুন <i
                                class="fas fa-arrow-right ms-1"></i></a>
                    </div>
                </div>
                <div id="emergency-requests-container" class="row g-4">
                    <!-- Skeleton Loading -->
                    <div class="col-12 text-center py-5">
                        <div class="spinner-border text-danger" role="status"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. Why Join Section -->
        <section class="py-5 bg-dark text-white position-relative overflow-hidden">
            <div class="container py-5">
                <div class="row align-items-center">
                    <div class="col-lg-6 mb-5 mb-lg-0">
                        <img src="https://images.unsplash.com/photo-1615461066841-6116ecaaba7f?q=80&w=1000&auto=format&fit=crop"
                            class="img-fluid rounded-4 shadow-lg" alt="Blood Donation">
                    </div>
                    <div class="col-lg-6 ps-lg-5">
                        <h2 class="display-5 fw-extrabold mb-4">কেন রক্ত দান করবেন?</h2>
                        <ul class="list-unstyled mb-5">
                            <li class="mb-3 d-flex align-items-start">
                                <i class="fas fa-check-circle text-warning mt-1 me-3 fs-4"></i>
                                <div>
                                    <h5 class="fw-bold mb-1">জীবন রক্ষা</h5>
                                    <p class="opacity-75">আপনার দান করা রক্ত ৪ জন মানুষের জীবন বাঁচাতে পারে।</p>
                                </div>
                            </li>
                            <li class="mb-3 d-flex align-items-start">
                                <i class="fas fa-check-circle text-warning mt-1 me-3 fs-4"></i>
                                <div>
                                    <h5 class="fw-bold mb-1">স্বাস্থ্য উপকারিতা</h5>
                                    <p class="opacity-75">রক্ত দান করলে হৃদরোগের ঝুঁকি কমে এবং শরীরে নতুন রক্ত কণিকা তৈরি
                                        হয়।</p>
                                </div>
                            </li>
                            <li class="mb-3 d-flex align-items-start">
                                <i class="fas fa-check-circle text-warning mt-1 me-3 fs-4"></i>
                                <div>
                                    <h5 class="fw-bold mb-1">সামাজিক দায়িত্ব</h5>
                                    <p class="opacity-75">একজন সচেতন নাগরিক হিসেবে রক্তদান করা আমাদের নৈতিক দায়িত্ব।</p>
                                </div>
                            </li>
                        </ul>
                        <a href="{{ route('register') }}" class="btn btn-warning btn-lg px-5 fw-bold rounded-pill">এখনই
                            নিবন্ধিত হোন</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- 5. Top Donors (Heroes) -->
        <section class="py-5">
            <div class="container py-5">
                <h2 class="text-center fw-extrabold mb-5">বর্তমানে রক্ত দিতে প্রস্তুত <span
                        class="text-danger">হিরোরা</span></h2>
                <div id="ready-donors-container" class="row g-4">
                    <!-- Donors load here -->
                </div>
            </div>
        </section>

        <!-- 6. Features Grid -->
        <section class="py-5 bg-light">
            <div class="container py-5">
                <div class="row g-4 text-center">
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm p-4 h-100 rounded-4">
                            <i class="fas fa-mobile-alt text-danger fs-1 mb-4"></i>
                            <h5 class="fw-bold">PWA অ্যাপ</h5>
                            <p class="text-muted small">ফোন থেকে সরাসরি অ্যাপের মতো ব্যবহার করুন।</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm p-4 h-100 rounded-4">
                            <i class="fas fa-bolt text-danger fs-1 mb-4"></i>
                            <h5 class="fw-bold">তাত্ক্ষণিক যোগাযোগ</h5>
                            <p class="text-muted small">রক্তদাতার সাথে সরাসরি কল বা মেসেজে কথা বলুন।</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm p-4 h-100 rounded-4">
                            <i class="fas fa-shield-alt text-danger fs-1 mb-4"></i>
                            <h5 class="fw-bold">নিরাপদ ও প্রাইভেট</h5>
                            <p class="text-muted small">আপনার তথ্য আমাদের কাছে শতভাগ নিরাপদ।</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm p-4 h-100 rounded-4">
                            <i class="fas fa-donate text-danger fs-1 mb-4"></i>
                            <h5 class="fw-bold">সহজ অনুদান</h5>
                            <p class="text-muted small">বিকাশ বা নগদের মাধ্যমে প্ল্যাটফর্মটিকে সাহায্য করুন।</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Offline Notification Banner -->
    <div id="offline-banner" class="bg-dark text-white text-center py-2 fixed-bottom fw-bold shadow-lg"
        style="display: none; z-index: 1050; border-top: 3px solid #ffc107;">
        <i class="fas fa-wifi-slash text-warning me-2"></i> আপনি এখন অফলাইনে আছেন। ক্যাশ ডেটা দেখানো হচ্ছে।
    </div>

    <!-- Global Toast Container -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1080">
        <div id="global-toast" class="toast align-items-center text-white bg-danger border-0" role="alert"
            aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body" id="toast-message"></div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                    aria-label="Close"></button>
            </div>
        </div>
    </div>

    <style>
        .fw-extrabold {
            font-weight: 800;
        }

        .shadow-2xl {
            shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .animate__delay-1s {
            animation-delay: 0.5s;
        }

        .animate__delay-2s {
            animation-delay: 1s;
        }

        .hero-section {
            background-attachment: fixed;
        }
    </style>
@endsection
