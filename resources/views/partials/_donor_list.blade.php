@if($donors->count() > 0)
        <div class="row g-4">
            @foreach($donors as $donor)
                <div class="col-md-6 col-lg-4">
                    <div class="donor-card bg-white p-3 h-100 d-flex flex-column">
                        <div class="d-flex align-items-center mb-3">
                            <div class="blood-badge me-3">
                                {{ $donor->blood_group }}
                            </div>
                            <div>
                                <h5 class="mb-1 fw-bold text-dark">{{ $donor->name }}</h5>
                                <p class="text-muted mb-0 small">
                                    <i class="fas fa-map-marker-alt text-danger me-1"></i>
                                    @if($donor->location)
                                        {{ $donor->location->name }},
                                        {{ optional($donor->location->parent)->name }},
                                        {{ optional(optional($donor->location->parent)->parent)->name }}
                                    @else
                                        লোকেশন দেওয়া নেই
                                    @endif
                                </p>
                            </div>
                        </div>
                        
                        <div class="d-flex flex-wrap gap-2 mt-auto pt-3 border-top">
                            <!-- Show Phone Button -->
                            <button class="btn btn-sm btn-outline-danger flex-grow-1 show-phone-btn fw-bold" data-id="{{ $donor->id }}">
                                <i class="fas fa-phone-alt me-1"></i> নম্বর দেখুন
                            </button>
                            
                            <!-- Mark as Assisted -->
                            <button class="btn btn-sm btn-success mark-assisted-btn" data-id="{{ $donor->id }}" title="সহায়তা পেয়েছেন">
                                <i class="fas fa-check"></i>
                            </button>

                            <!-- Report Button -->
                            <button class="btn btn-sm btn-warning report-btn text-dark" data-id="{{ $donor->id }}" data-name="{{ $donor->name }}" data-bs-toggle="modal" data-bs-target="#reportModal" title="রিপোর্ট করুন">
                                <i class="fas fa-exclamation-triangle"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    
    <!-- Pagination Links -->
    <div class="d-flex justify-content-center mt-4">
        {{ $donors->links('pagination::bootstrap-5') }}
    </div>
@else
    <div class="alert alert-warning text-center shadow-sm">
        No donors found matching your criteria.
    </div>
@endif
