@extends('layouts.app')

@section('title', 'Search Donors | BloodSync Donation')

@section('content')
    <style>
        .select2-container .select2-selection--single {
            height: 38px;
            border: 1px solid #ced4da;
            border-radius: 0.375rem;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 36px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px;
        }

        .loading-overlay {
            display: none;
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.8);
            z-index: 10;
            text-align: center;
            padding-top: 100px;
        }

        .result-area {
            position: relative;
            min-height: 300px;
        }
    </style>

    <div class="container pb-5 mt-4">
        <div class="row">
            <!-- Sidebar Filters -->
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-header bg-danger text-white" style="border-radius: 12px 12px 0 0;">
                        <h5 class="mb-0 fw-bold"><i class="fas fa-filter me-2"></i> ফিল্টার করুন</h5>
                    </div>
                    <div class="card-body">
                        <form id="searchForm">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted small">রক্তের গ্রুপ</label>
                                <select name="blood_group" id="blood_group" class="form-select select2 filter-input">
                                    <option value="">যেকোনো রক্তের গ্রুপ</option>
                                    @foreach (['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $bg)
                                        <option value="{{ $bg }}"
                                            {{ request('blood_group') == $bg ? 'selected' : '' }}>{{ $bg }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted small">বিভাগ</label>
                                <select name="division_id" id="division" class="form-select select2 filter-input">
                                    <option value="">সব বিভাগ</option>
                                    @foreach ($divisions as $division)
                                        <option value="{{ $division->id }}"
                                            {{ request('division') == $division->id ? 'selected' : '' }}>
                                            {{ $division->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted small">জেলা</label>
                                <select name="district_id" id="district" class="form-select select2 filter-input" disabled>
                                    <option value="">সব জেলা</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted small">উপজেলা</label>
                                <select name="upazila_id" id="upazila" class="form-select select2 filter-input" disabled>
                                    <option value="">সব উপজেলা</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-muted small">ইউনিয়ন</label>
                                <select name="union_id" id="union" class="form-select select2 filter-input" disabled>
                                    <option value="">সব ইউনিয়ন</option>
                                </select>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Results Area -->
            <div class="col-md-8">
                <div class="result-area">
                    <!-- Loading Spinner -->
                    <div class="loading-overlay" id="loadingSpinner">
                        <div class="spinner-border text-danger" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <div class="mt-2 text-danger fw-bold">ফলাফল খোঁজা হচ্ছে...</div>
                    </div>

                    <!-- Donor List Container -->
                    <div id="donorListContainer">
                        <!-- Partial view will be injected here -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Report Modal -->
    <div class="modal fade" id="reportModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">রিপোর্ট করুন: <span id="reported_user_name"></span></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="reportForm">
                    <div class="modal-body">
                        <input type="hidden" name="reported_user_id" id="reported_user_id">
                        <div class="mb-3">
                            <label class="form-label fw-bold text-muted small">রিপোর্টের কারণ</label>
                            <select name="reason" class="form-select" required>
                                <option value="">কারণ নির্বাচন করুন</option>
                                <option value="Fake Info">ভুয়া রক্তদান তথ্য</option>
                                <option value="Misbehavior">অনুচিত আচরণ</option>
                                <option value="Spam">স্প্যাম / প্রতারক</option>
                                <option value="Other">অন্যান্য</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold text-muted small">বিস্তারিত (ঐচ্ছিক)</label>
                            <textarea name="details" class="form-control" rows="3" placeholder="আরও কিছু বিস্তারিত জানান..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">বাতিল করুন</button>
                        <button type="submit" class="btn btn-danger" id="submitReportBtn">রিপোর্ট জমা দিন</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // Setup CSRF Token for AJAX requests
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Initialize Select2
            $('.select2').select2({
                width: '100%'
            });

            // Location Chaining Logic
            function loadLocations(parentId, targetSelectId, targetLabel) {
                let targetSelect = $('#' + targetSelectId);
                targetSelect.empty().append('<option value="">সব ' + targetLabel + '</option>');

                if (targetSelectId === 'district') {
                    $('#upazila').empty().append('<option value="">সব উপজেলা</option>').prop('disabled', true);
                    $('#union').empty().append('<option value="">সব ইউনিয়ন</option>').prop('disabled', true);
                } else if (targetSelectId === 'upazila') {
                    $('#union').empty().append('<option value="">সব ইউনিয়ন</option>').prop('disabled', true);
                }

                if (parentId) {
                    $.ajax({
                        url: '/locations/' + parentId,
                        type: 'GET',
                        dataType: 'json',
                        success: function(response) {
                            if (response.success && response.data.length > 0) {
                                $.each(response.data, function(key, location) {
                                    targetSelect.append('<option value="' + location.id + '">' +
                                        location.name + '</option>');
                                });
                                targetSelect.prop('disabled', false);

                                // Auto trigger if pre-filled from GET params
                                let selectedVal =
                                "{{ request('district') }}"; // this might need dynamic handling, omitting for simplicity

                            } else {
                                targetSelect.prop('disabled', true);
                            }
                        }
                    });
                } else {
                    targetSelect.prop('disabled', true);
                }
            }

            $('#division').on('change', function() {
                loadLocations($(this).val(), 'district', 'জেলা');
            });

            $('#district').on('change', function() {
                loadLocations($(this).val(), 'upazila', 'উপজেলা');
            });

            $('#upazila').on('change', function() {
                loadLocations($(this).val(), 'union', 'ইউনিয়ন');
            });

            // AJAX Search Logic
            function fetchDonors(page = 1) {
                $('#loadingSpinner').show();
                let formData = $('#searchForm').serialize() + '&page=' + page;

                $.ajax({
                    url: '{{ route('search.fetch') }}',
                    type: 'GET',
                    data: formData,
                    success: function(response) {
                        $('#donorListContainer').html(response);
                    },
                    error: function() {
                        $('#donorListContainer').html(
                            '<div class="alert alert-danger">Error fetching donors. Please try again.</div>'
                            );
                    },
                    complete: function() {
                        $('#loadingSpinner').hide();
                    }
                });
            }

            // Trigger Search on Filter Change
            $('.filter-input').on('change', function() {
                fetchDonors(1);
            });

            // Handle Pagination Clicks via AJAX
            $(document).on('click', '.pagination a', function(e) {
                e.preventDefault();
                let page = $(this).attr('href').split('page=')[1];
                fetchDonors(page);
            });

            // Mark as Assisted Logic
            $(document).on('click', '.mark-assisted-btn', function() {
                let btn = $(this);
                let userId = btn.data('id');

                if (confirm('Are you sure you want to mark this donor as assisted?')) {
                    btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

                    $.ajax({
                        url: '/search/mark-assisted/' + userId,
                        type: 'POST',
                        success: function(response) {
                            if (response.success) {
                                btn.removeClass('btn-success').addClass(
                                    'btn-outline-success disabled').html(
                                    '<i class="fas fa-check-double"></i>');
                            }
                        },
                        error: function() {
                            alert('Failed to update. Please try again.');
                            btn.prop('disabled', false).html('<i class="fas fa-check"></i>');
                        }
                    });
                }
            });

            // Phone Number Reveal Logic (Anti-Scraping)
            $(document).on('click', '.show-phone-btn', function() {
                let btn = $(this);
                let userId = btn.data('id');

                btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

                $.ajax({
                    url: '/search/log-phone-view/' + userId,
                    type: 'POST',
                    success: function(response) {
                        if (response.success) {
                            btn.replaceWith('<a href="tel:' + response.phone +
                                '" class="btn btn-sm btn-danger flex-grow-1 fw-bold"><i class="fas fa-phone-alt me-1"></i> ' +
                                response.phone + '</a>');
                        }
                    },
                    error: function() {
                        btn.prop('disabled', false).html(
                            '<i class="fas fa-phone-alt me-1"></i> নম্বর দেখুন');
                        alert('Error loading phone number.');
                    }
                });
            });

            // Report Logic
            $('#reportForm').on('submit', function(e) {
                e.preventDefault();
                let btn = $('#submitReportBtn');
                btn.prop('disabled', true).text('Submitting...');

                $.ajax({
                    url: '{{ route('report.store') }}',
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        if (response.success) {
                            alert(response.message);
                            $('#reportModal').modal('hide');
                            $('#reportForm')[0].reset();
                        }
                    },
                    error: function(xhr) {
                        alert('Error submitting report. Please log in or check fields.');
                    },
                    complete: function() {
                        btn.prop('disabled', false).text('রিপোর্ট জমা দিন');
                    }
                });
            });

            // Set Data for Report Modal
            $(document).on('click', '.report-btn', function() {
                $('#reported_user_id').val($(this).data('id'));
                $('#reported_user_name').text($(this).data('name'));
            });

            // Initial fetch
            // If there are preset GET params from homepage, trigger district loading if division is preset
            let divisionId = $('#division').val();
            if (divisionId) {
                // It will trigger search automatically via change or we just do fetchDonors
            }
            fetchDonors();
        });
    </script>
@endpush
