<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register as Donor | BloodSync Donation</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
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
    </style>
</head>

<body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand text-danger fw-bold" href="{{ route('home') }}">BloodSync Blood</a>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-danger text-white">
                        <h4 class="mb-0">Donor Registration</h4>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('register.store') }}" method="POST">
                            @csrf
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control"
                                        value="{{ old('name') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Blood Group <span class="text-danger">*</span></label>
                                    <select name="blood_group" class="form-select" required>
                                        <option value="">Select Blood Group</option>
                                        @foreach (['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $bg)
                                            <option value="{{ $bg }}"
                                                {{ old('blood_group') == $bg ? 'selected' : '' }}>{{ $bg }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                                    <input type="text" name="phone" class="form-control"
                                        value="{{ old('phone') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control"
                                        value="{{ old('email') }}" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Password <span class="text-danger">*</span></label>
                                    <input type="password" name="password" class="form-control" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Confirm Password <span
                                            class="text-danger">*</span></label>
                                    <input type="password" name="password_confirmation" class="form-control" required>
                                </div>
                            </div>

                            <!-- Location Section -->
                            <h5 class="mt-4 mb-3 border-bottom pb-2">Location Information</h5>

                            <!-- Note: Based on LocationSeeder we start with Division -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Division <span class="text-danger">*</span></label>
                                    <select id="division" class="form-select select2" required>
                                        <option value="">Select Division</option>
                                        @foreach ($divisions as $division)
                                            <option value="{{ $division->id }}">{{ $division->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">District <span class="text-danger">*</span></label>
                                    <select id="district" class="form-select select2" disabled required>
                                        <option value="">Select District</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Upazila <span class="text-danger">*</span></label>
                                    <select id="upazila" name="location_id" class="form-select select2" disabled
                                        required>
                                        <option value="">Select Upazila</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Facebook Profile URL</label>
                                    <input type="url" name="facebook_url" class="form-control"
                                        value="{{ old('facebook_url') }}">
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Last Donated Date (if any)</label>
                                    <input type="date" name="last_donated_at" class="form-control"
                                        value="{{ old('last_donated_at') }}">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-danger w-100">Register as Donor</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            // Initialize Select2
            $('.select2').select2({
                width: '100%'
            });

            // Reusable function to load locations
            function loadLocations(parentId, targetSelectId, targetLabel) {
                let targetSelect = $('#' + targetSelectId);
                targetSelect.empty().append('<option value="">Select ' + targetLabel + '</option>');
                targetSelect.prop('disabled', true);

                // Also disable subsequent dropdowns
                if (targetSelectId === 'district') {
                    $('#upazila').empty().append('<option value="">Select Upazila</option>').prop('disabled', true);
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
                            }
                        },
                        error: function() {
                            alert('Error loading locations. Please try again.');
                        }
                    });
                }
            }

            // On Division change
            $('#division').on('change', function() {
                loadLocations($(this).val(), 'district', 'District');
            });

            // On District change
            $('#district').on('change', function() {
                loadLocations($(this).val(), 'upazila', 'Upazila');
            });
        });
    </script>
</body>

</html>
