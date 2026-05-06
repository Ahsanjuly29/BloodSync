class PerformanceOptimizer {
    constructor() {
        this.init();
    }

    init() {
        this.loadDeferredStats();
        this.loadReadyDonors();
        this.initLocationChaining();
        this.initAjaxSearch();
    }

    loadDeferredStats() {
        const statsContainer = document.getElementById('stats-container');
        if (!statsContainer) return;

        fetch('/api/stats')
            .then(res => res.json())
            .then(data => {
                document.getElementById('total-donors-count').innerText = data.donors;
                document.getElementById('total-assisted-count').innerText = data.assisted;
            })
            .catch(err => console.error('Stats loading failed', err));
    }

    loadReadyDonors() {
        const container = document.getElementById('ready-donors-grid');
        if (!container) return;

        fetch('/api/ready-donors')
            .then(res => res.json())
            .then(donors => {
                if(donors.length === 0) {
                    container.innerHTML = '<p class="text-center text-muted">No donors available right now.</p>';
                    return;
                }
                
                let html = '<div class="row g-3">';
                donors.forEach(donor => {
                    let loc = donor.location ? donor.location.name : 'Unknown';
                    html += `
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm donor-card h-100">
                                <div class="card-body d-flex align-items-center">
                                    <div class="blood-badge me-3">${donor.blood_group}</div>
                                    <div>
                                        <h6 class="mb-1 fw-bold text-dark">${donor.name}</h6>
                                        <small class="text-muted"><i class="fas fa-map-marker-alt text-danger me-1"></i> ${loc}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                });
                html += '</div>';
                container.innerHTML = html;
            });
    }

    initLocationChaining() {
        if(typeof jQuery === 'undefined') return;

        function loadOptions(parentId, targetId, defaultLabel) {
            let target = $(targetId);
            target.html(`<option value="">${defaultLabel}</option>`).prop('disabled', true);
            
            if (parentId) {
                $.get(`/locations/${parentId}`, function(data) {
                    if (data.length > 0) {
                        let options = `<option value="">${defaultLabel}</option>`;
                        data.forEach(loc => { options += `<option value="${loc.id}">${loc.name}</option>`; });
                        target.html(options).prop('disabled', false);
                    }
                });
            }
        }

        $('#home_division').on('change', function() {
            loadOptions($(this).val(), '#home_district', 'জেলা নির্বাচন করুন');
            $('#home_upazila').html('<option value="">উপজেলা নির্বাচন করুন</option>').prop('disabled', true);
        });

        $('#home_district').on('change', function() {
            loadOptions($(this).val(), '#home_upazila', 'উপজেলা নির্বাচন করুন');
        });
    }

    initAjaxSearch() {
        // Fast UI search bindings can go here
    }
}

document.addEventListener('DOMContentLoaded', () => {
    new PerformanceOptimizer();
});
