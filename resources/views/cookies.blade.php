@extends('layouts.app')

@section('content')

<div class="breadcrumb-area">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="bz-breadcrumb-wrap d-flex justify-content-between align-items-center">
                    <div class="bz-breadcrumb-content">
                        <h3 class="bz-breadcrumb-content-title">Cookie Policy</h3>
                        <span class="bz-breadcrumb-content-subtitle">How we use cookies</span>
                    </div>
                    <div class="bz-breadcrumb-list">
                        <a href="{{ route('welcome') }}">Home</a>
                        <span>Cookie Policy</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="cookies-policy-area pt-100 pb-70">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="cookies-content">
                    
                    <!-- Introduction -->
                    <div class="intro-text mb-5">
                        <h2 class="mb-3">Cookie Policy</h2>
                        <p class="lead">Last Updated: {{ date('F d, Y') }}</p>
                        <p>This Cookie Policy explains what cookies are, how we use them, and how you can manage your cookie preferences.</p>
                    </div>
                    
                    <!-- What are Cookies -->
                    <div class="policy-section mb-5">
                        <h3 class="mb-4 border-bottom pb-2">
                            <i class="fas fa-cookie-bite text-warning me-2"></i>
                            What Are Cookies?
                        </h3>
                        <p>Cookies are small text files that are stored on your computer or mobile device when you visit a website. They help websites remember information about your visit, which can make it easier to visit the site again and make the site more useful to you.</p>
                    </div>
                    
                    <!-- Why We Use Cookies -->
                    <div class="policy-section mb-5">
                        <h3 class="mb-4 border-bottom pb-2">
                            <i class="fas fa-question-circle text-info me-2"></i>
                            Why Do We Use Cookies?
                        </h3>
                        
                        <div class="row mt-4">
                            <div class="col-md-4 mb-4">
                                <div class="feature-card p-4 border rounded h-100 text-center">
                                    <div class="feature-icon mb-3">
                                        <i class="fas fa-cogs fa-2x text-primary"></i>
                                    </div>
                                    <h5>Essential Cookies</h5>
                                    <p class="small">Required for the website to function. Cannot be turned off.</p>
                                    <span class="badge bg-primary">Always Active</span>
                                </div>
                            </div>
                            
                            <div class="col-md-4 mb-4">
                                <div class="feature-card p-4 border rounded h-100 text-center">
                                    <div class="feature-icon mb-3">
                                        <i class="fas fa-user-cog fa-2x text-success"></i>
                                    </div>
                                    <h5>Functional Cookies</h5>
                                    <p class="small">Remember your preferences and settings for a better experience.</p>
                                    <span class="badge bg-success">Optional</span>
                                </div>
                            </div>
                            
                            <div class="col-md-4 mb-4">
                                <div class="feature-card p-4 border rounded h-100 text-center">
                                    <div class="feature-icon mb-3">
                                        <i class="fas fa-chart-line fa-2x text-info"></i>
                                    </div>
                                    <h5>Analytics Cookies</h5>
                                    <p class="small">Help us understand how visitors use our website.</p>
                                    <span class="badge bg-info">Optional</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Manage Your Preferences -->
                    <div class="policy-section mb-5">
                        <h3 class="mb-4 border-bottom pb-2">
                            <i class="fas fa-user-check text-success me-2"></i>
                            Manage Your Cookie Preferences
                        </h3>
                        
                        <div class="preference-box p-4 border rounded">
                            <p class="mb-3">You can manage your cookie preferences here:</p>
                            
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" id="prefEssential" checked disabled style="transform: scale(1.3);">
                                        <label class="form-check-label ms-2" for="prefEssential">
                                            <strong>Essential Cookies</strong>
                                            <small class="d-block text-muted">Required for website functionality. Cannot be disabled.</small>
                                        </label>
                                    </div>
                                    
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" id="prefFunctional" checked style="transform: scale(1.3);">
                                        <label class="form-check-label ms-2" for="prefFunctional">
                                            <strong>Functional Cookies</strong>
                                            <small class="d-block text-muted">Remember your preferences and settings</small>
                                        </label>
                                    </div>
                                    
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" id="prefAnalytics" checked style="transform: scale(1.3);">
                                        <label class="form-check-label ms-2" for="prefAnalytics">
                                            <strong>Analytics Cookies</strong>
                                            <small class="d-block text-muted">Help us improve our website</small>
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="col-md-4 d-flex align-items-center justify-content-center">
                                    <div class="text-center">
                                        <button id="savePreferences" class="btn btn-primary btn-lg mb-2">
                                            <i class="fas fa-save me-2"></i> Save Preferences
                                        </button>
                                        <button id="clearPreferences" class="btn btn-outline-secondary btn-sm">
                                            <i class="fas fa-undo me-1"></i> Reset
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Browser Guides -->
                    <div class="policy-section mb-5">
                        <h3 class="mb-4 border-bottom pb-2">
                            <i class="fas fa-tools text-info me-2"></i>
                            Manage Cookies in Your Browser
                        </h3>
                        
                        <p>You can also control cookies through your browser settings:</p>
                        
                        <div class="row mt-3">
                            <div class="col-6 col-md-3 mb-3">
                                <a href="https://support.google.com/chrome/answer/95647" target="_blank" class="btn btn-outline-primary w-100">
                                    <i class="fab fa-chrome me-2"></i> Chrome
                                </a>
                            </div>
                            <div class="col-6 col-md-3 mb-3">
                                <a href="https://support.mozilla.org/en-US/kb/enable-and-disable-cookies-website-preferences" target="_blank" class="btn btn-outline-danger w-100">
                                    <i class="fab fa-firefox me-2"></i> Firefox
                                </a>
                            </div>
                            <div class="col-6 col-md-3 mb-3">
                                <a href="https://support.apple.com/guide/safari/manage-cookies-and-website-data-sfri11471/mac" target="_blank" class="btn btn-outline-primary w-100">
                                    <i class="fab fa-safari me-2"></i> Safari
                                </a>
                            </div>
                            <div class="col-6 col-md-3 mb-3">
                                <a href="https://support.microsoft.com/en-us/microsoft-edge/delete-cookies-in-microsoft-edge-63947406-40ac-c3b8-57b9-2a946a29ae09" target="_blank" class="btn btn-outline-info w-100">
                                    <i class="fab fa-edge me-2"></i> Edge
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Contact -->
                    <div class="policy-section">
                        <h3 class="mb-4 border-bottom pb-2">
                            <i class="fas fa-envelope text-primary me-2"></i>
                            Contact Us
                        </h3>
                        
                        <div class="contact-box p-4 bg-light rounded">
                            <p>If you have any questions about our use of cookies:</p>
                            <div class="row">
                                <div class="col-md-6">
                                    <h5 class="mb-3">Email Support</h5>
                                    <p class="mb-1">
                                        <i class="fas fa-envelope me-2 text-primary"></i>
                                        <strong>Email:</strong> homespiredltd@gmail.com
                                    </p>
                                    <p class="mb-0">
                                        <i class="fas fa-clock me-2 text-primary"></i>
                                        <strong>Response Time:</strong> Within 2 business days
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <h5 class="mb-3">Quick Actions</h5>
                                    <div class="d-grid gap-2">
                                        <button id="acceptAllInPage" class="btn btn-success">
                                            <i class="fas fa-check me-2"></i> Accept All Cookies
                                        </button>
                                        <button id="essentialOnlyInPage" class="btn btn-outline-secondary">
                                            Essential Cookies Only
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .cookies-content {
        max-width: 1000px;
        margin: 0 auto;
    }
    
    .policy-section {
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        margin-bottom: 30px;
    }
    
    .feature-card {
        transition: transform 0.3s ease;
    }
    
    .feature-card:hover {
        transform: translateY(-5px);
    }
    
    .preference-box {
        border-left: 4px solid #28a745;
    }
    
    .contact-box {
        border-left: 4px solid #007bff;
    }
    
    @media (max-width: 768px) {
        .policy-section {
            padding: 20px;
        }
        
        .btn-lg {
            width: 100%;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Load saved preferences
    const savedChoice = localStorage.getItem('cookieConsentChoice');
    const functionalPref = document.getElementById('prefFunctional');
    const analyticsPref = document.getElementById('prefAnalytics');
    const saveBtn = document.getElementById('savePreferences');
    const clearBtn = document.getElementById('clearPreferences');
    const acceptAllInPage = document.getElementById('acceptAllInPage');
    const essentialOnlyInPage = document.getElementById('essentialOnlyInPage');
    
    // Set initial states based on saved choice
    if (savedChoice === 'all') {
        functionalPref.checked = true;
        analyticsPref.checked = true;
    } else if (savedChoice === 'essential' || savedChoice === 'rejected') {
        functionalPref.checked = false;
        analyticsPref.checked = false;
    }
    
    // Save preferences
    saveBtn.addEventListener('click', function() {
        const functional = functionalPref.checked;
        const analytics = analyticsPref.checked;
        
        if (functional && analytics) {
            localStorage.setItem('cookieConsentChoice', 'all');
            showAlert('All cookies accepted. Thank you!', 'success');
        } else if (!functional && !analytics) {
            localStorage.setItem('cookieConsentChoice', 'essential');
            showAlert('Only essential cookies enabled.', 'info');
        } else {
            localStorage.setItem('cookieConsentChoice', 'custom');
            showAlert('Custom cookie preferences saved.', 'success');
        }
    });
    
    // Clear preferences
    clearBtn.addEventListener('click', function() {
        localStorage.removeItem('cookieConsentChoice');
        functionalPref.checked = true;
        analyticsPref.checked = true;
        showAlert('Preferences reset to default.', 'info');
    });
    
    // Accept All from page
    acceptAllInPage.addEventListener('click', function() {
        localStorage.setItem('cookieConsentChoice', 'all');
        functionalPref.checked = true;
        analyticsPref.checked = true;
        showAlert('All cookies accepted. Thank you!', 'success');
    });
    
    // Essential Only from page
    essentialOnlyInPage.addEventListener('click', function() {
        localStorage.setItem('cookieConsentChoice', 'essential');
        functionalPref.checked = false;
        analyticsPref.checked = false;
        showAlert('Only essential cookies enabled.', 'info');
    });
    
    // Show alert
    function showAlert(message, type) {
        Swal.fire({
            icon: type,
            title: message,
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
        });
    }
});
</script>

@endsection