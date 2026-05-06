import './pwa-handler.js';

document.addEventListener('DOMContentLoaded', async () => {
    const emergencyContainer = document.getElementById('emergency-requests-container');
    const donorContainer = document.getElementById('ready-donors-container');
    const divSelect = document.getElementById('division-id');
    const distSelect = document.getElementById('district-id');
    const heroCount = document.getElementById('hero-count');
    const donationCount = document.getElementById('donation-count');
    const paymentContainer = document.getElementById('payment-gateways-container');

    // Advanced Fetch with Retry Mechanism and CSRF support
    async function fetchWithRetry(url, options = {}, retries = 2) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        
        const defaultHeaders = {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        };

        options.headers = { ...defaultHeaders, ...options.headers };

        try {
            const response = await fetch(url, options);
            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
            return await response.json();
        } catch (error) {
            if (retries > 0) {
                console.log(`Retrying ${url}... (${retries} left)`);
                return await fetchWithRetry(url, options, retries - 1);
            }
            throw error;
        }
    }

    // 1. Fetch Stats (From web API as before)
    try {
        const data = await fetchWithRetry('/api/stats');
        if(heroCount) heroCount.innerText = data.donors + '+';
        if(donationCount) donationCount.innerText = data.assisted + '+';
    } catch(e) {
        console.error('Stats error', e);
    }

    // 2. Fetch Divisions
    if(divSelect) {
        try {
            const divisions = await fetchWithRetry('/api/divisions');
            let html = '<option value="">বিভাগ</option>';
            divisions.forEach(d => html += `<option value="${d.id}">${d.name}</option>`);
            divSelect.innerHTML = html;
        } catch(e) {}

        divSelect.addEventListener('change', async function() {
            const divId = this.value;
            if(!divId) {
                distSelect.innerHTML = '<option value="">জেলা</option>';
                distSelect.disabled = true;
                return;
            }
            distSelect.disabled = false;
            distSelect.innerHTML = '<option>লোড হচ্ছে...</option>';
            try {
                const districts = await fetchWithRetry(`/api/locations/districts/${divId}`);
                let html = '<option value="">জেলা</option>';
                districts.forEach(d => html += `<option value="${d.id}">${d.name}</option>`);
                distSelect.innerHTML = html;
            } catch(e) {}
        });
    }

    // 3. Fetch Emergency Requests
    if(emergencyContainer) {
        try {
            const data = await fetchWithRetry('/api/emergency-requests');
            if (data.length > 0) {
                emergencyContainer.innerHTML = data.map(req => `
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm p-3 rounded-4">
                            <div class="d-flex justify-content-between">
                                <span class="badge bg-danger">${req.blood_group}</span>
                                <small class="text-muted"><i class="fas fa-map-marker-alt me-1"></i> ${req.location}</small>
                            </div>
                        </div>
                    </div>
                `).join('');
            } else {
                emergencyContainer.innerHTML = '<div class="col-12 text-center py-4 text-muted small">এই মুহূর্তে কোনো জরুরি আবেদন নেই।</div>';
            }
        } catch (e) {
            emergencyContainer.innerHTML = '<div class="col-12 text-center py-4 text-danger small">সার্ভার এরর!</div>';
        }
    }

    // 4. Fetch Ready Donors
    if(donorContainer) {
        try {
            const donors = await fetchWithRetry('/api/ready');
            if (donors.length > 0) {
                donorContainer.innerHTML = donors.map(donor => `
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100 rounded-4">
                            <div class="card-body d-flex align-items-center">
                                <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center fw-bold me-3" style="width:50px; height:50px; font-size:1.2rem;">
                                    ${donor.blood_group}
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold text-dark">${donor.name}</h6>
                                    <small class="text-muted"><i class="fas fa-map-marker-alt text-danger me-1"></i> ${donor.location ? donor.location.name : 'Unknown'}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                `).join('');
            } else {
                donorContainer.innerHTML = '<div class="col-12 text-center py-4 text-muted small">বর্তমানে কোনো ডোনার পাওয়া যায়নি।</div>';
            }
        } catch (e) {
            donorContainer.innerHTML = '<div class="col-12 text-center py-4 text-danger small">সার্ভার এরর!</div>';
        }
    }

    // 5. Fetch Payment Methods
    if(paymentContainer) {
        try {
            const data = await fetchWithRetry('/api/payment-methods');
            if (data.length > 0) {
                let html = '';
                data.forEach(method => {
                    html += `<span class="badge bg-light text-dark border p-2 shadow-sm fs-6">${method.provider.toUpperCase()}</span>`;
                });
                paymentContainer.innerHTML = html;
            } else {
                paymentContainer.innerHTML = '<span class="text-muted small">কোনো পেমেন্ট মেথড এক্টিভ নেই</span>';
            }
        } catch (e) {
            paymentContainer.innerHTML = '';
        }
    }
});
