<x-app-layout>
    <x-slot name="header">
        <!-- Main Content - Removed redundant navbar -->
        <div class="container mt-4">
            <!-- User Info Banner -->
            <div class="user-info-banner mb-4 p-3 rounded-3 d-flex justify-content-end align-items-center">
                <div class="user-timestamp text-end text-muted">
                    <small class="d-block"><span class="fw-medium"></span></small>
                    <small class="d-block"><span class="fw-medium"></span></small>
                </div>
            </div>
            
            <!-- Hero Section -->
            <div class="row align-items-center mb-7 g-5">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4" style="color: #0F172A;">
                        Crafting Unforgettable Cambodian Journeys
                    </h1>
                    <p class="lead text-muted mb-5">
                        Where ancient wonders meet modern luxury, creating experiences that showcase the authentic beauty of Cambodia.
                    </p>
                    <a href="{{ route('home') }}" class="btn btn-success btn-lg rounded-pill px-5 py-3 shadow-sm">
                        Plan Your Journey <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
                <div class="col-lg-6">
                    <div class="position-relative rounded-4 overflow-hidden shadow-lg">
                        <img src="{{ asset('images/review/meeting.jpg') }}"
                             class="img-fluid" 
                             alt="Cambodian Culture"
                             style="min-height: 400px; object-fit: cover;">
                        <div class="position-absolute bottom-0 start-0 w-100 p-4 bg-dark-gradient">
                            <h3 class="text-white mb-0">"Travel is the only thing you buy that makes you richer"</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Diamond Divider -->
            <div class="text-center my-6">
                <div class="diamond-divider">
                    <i class="fas fa-gem text-success fs-1"></i>
                </div>
            </div>

            <!-- Our Story Section -->
            <div class="row mb-7 g-4">
                <div class="col-12 text-center mb-5">
                    <h2 class="fw-bold display-5" style="color: #0F172A;">Our Vision</h2>
                    <p class="text-muted mx-auto" style="max-width: 700px;">At Cambodia Travel, we're dedicated to showcasing the best of Cambodia's culture, heritage, and natural beauty.</p>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-lg h-100 rounded-4">
                        <div class="card-body p-4">
                            <div class="icon-wrapper bg-success-gradient rounded-3 mb-4">
                                <i class="fas fa-history text-white fs-2"></i>
                            </div>
                            <h3 class="fw-bold mb-3">Heritage</h3>
                            <p class="text-muted">Rooted in Cambodia's rich history, we've been crafting authentic travel experiences since 2010.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-lg h-100 rounded-4">
                        <div class="card-body p-4">
                            <div class="icon-wrapper bg-success-gradient rounded-3 mb-4">
                                <i class="fas fa-eye text-white fs-2"></i>
                            </div>
                            <h3 class="fw-bold mb-3">Vision</h3>
                            <p class="text-muted">Redefining luxury travel through sustainable practices and immersive cultural experiences.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-lg h-100 rounded-4">
                        <div class="card-body p-4">
                            <div class="icon-wrapper bg-success-gradient rounded-3 mb-4">
                                <i class="fas fa-trophy text-white fs-2"></i>
                            </div>
                            <h3 class="fw-bold mb-3">Excellence</h3>
                            <p class="text-muted">Award-winning service recognized by Travel+Leisure 3 years running.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Team Section -->
            <div class="row mb-7">
                <div class="col-12 text-center mb-5">
                    <h2 class="fw-bold display-5" style="color: #0F172A;">Meet Our Connoisseurs</h2>
                    <p class="text-muted mx-auto" style="max-width: 700px;">Our team of travel experts combines local knowledge with global expertise to create unforgettable experiences.</p>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card border-0 shadow-lg h-100 rounded-4 overflow-hidden team-card">
                        <img src="{{ asset('images/review/man.jpg') }}"
                             class="card-img-top" 
                             alt="Team Member"
                             style="height: 300px; object-fit: cover;">
                        <div class="card-body text-center">
                            <h4 class="fw-bold mb-1">Tang Piseth</h4>
                            <p class="text-muted mb-3">Coder/Designer/Brain storm</p>
                            <div class="team-social">
                                <a href="#" class="btn btn-success btn-sm rounded-pill px-3 shadow-sm">
                                    <i class="fas fa-envelope me-2"></i>Contact
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>

            <!-- Statistics Section -->
            <div class="row mb-7 g-4">
                <div class="col-12 text-center mb-5">
                    <h2 class="fw-bold display-5" style="color: #0F172A;">Our Impact</h2>
                    <p class="text-muted mx-auto" style="max-width: 700px;">The numbers speak to our commitment to excellence and customer satisfaction.</p>
                </div>
                <div class="col-md-3 text-center">
                    <div class="card border-0 shadow-lg h-100 rounded-4 py-4 stat-card">
                        <h2 class="display-3 fw-bold text-success">15K+</h2>
                        <p class="text-muted mb-0">Memorable Trips</p>
                    </div>
                </div>
                <div class="col-md-3 text-center">
                    <div class="card border-0 shadow-lg h-100 rounded-4 py-4 stat-card">
                        <h2 class="display-3 fw-bold text-success">98%</h2>
                        <p class="text-muted mb-0">Positive Reviews</p>
                    </div>
                </div>
                <div class="col-md-3 text-center">
                    <div class="card border-0 shadow-lg h-100 rounded-4 py-4 stat-card">
                        <h2 class="display-3 fw-bold text-success">100K+</h2>
                        <p class="text-muted mb-0">Recommendations</p>
                    </div>
                </div>
                <div class="col-md-3 text-center">
                    <div class="card border-0 shadow-lg h-100 rounded-4 py-4 stat-card">
                        <h2 class="display-3 fw-bold text-success">5★</h2>
                        <p class="text-muted mb-0">User Rating</p>
                    </div>
                </div>
            </div>

            <!-- CTA Section -->
            <div class="row mb-5">
                <div class="col-12">
                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden"
                        style="background: linear-gradient(135deg,rgb(58, 176, 93) 0%,rgb(48, 122, 197) 100%);">
                        <div class="card-body p-5 text-center text-white">
                            <h3 class="fw-bold mb-4">Begin Your Cambodian Odyssey</h3>
                            <p class="mb-4">Let us craft your perfect journey through the Kingdom of Wonder</p>
                            <a href="{{ route('provinces.index') }}" class="btn btn-light btn-lg px-5 py-3 rounded-pill shadow">
                                Start Planning <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>
</x-app-layout>

<style>
    .user-info-banner {
        background-color: rgba(255, 255, 255, 0.5);
        backdrop-filter: blur(5px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .hover-opacity-100:hover {
        opacity: 1 !important;
    }
    
    .bg-dark-gradient {
        background: linear-gradient(to top, rgba(0,0,0,0.9) 0%, rgba(0,0,0,0.4) 100%);
    }
    
    .diamond-divider {
        position: relative;
        height: 2px;
        background: rgba(0,0,0,0.1);
        margin: 2rem auto;
        max-width: 800px;
    }
    
    .diamond-divider i {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: white;
        padding: 0 1rem;
    }
    
    .bg-success-gradient {
        background: linear-gradient(135deg, rgb(58, 176, 93) 0%, rgb(48, 122, 197) 100%);
    }
    
    .icon-wrapper {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .team-card {
        transition: all 0.3s ease;
    }
    
    .team-card:hover {
        transform: translateY(-10px);
    }
    
    .stat-card {
        transition: all 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
    }
    
    .mb-6 {
        margin-bottom: 4rem;
    }
    
    .mb-7 {
        margin-bottom: 6rem;
    }
    
    .mt-6 {
        margin-top: 4rem;
    }
    
    .mt-7 {
        margin-top: 6rem;
    }
</style>