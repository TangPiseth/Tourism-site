@extends('layouts.app')

@section('content')
<div class="min-vh-100 bg-gradient-to-br from-blue-50 to-indigo-100">
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 text-white py-5">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <nav aria-label="breadcrumb" class="mb-3">
                        <ol class="breadcrumb bg-transparent p-0 mb-2">
                            <li class="breadcrumb-item">
                                <a href="{{ route('home') }}" class="text-white text-decoration-none opacity-75 hover-opacity-100">
                                    <i class="fas fa-home me-1"></i>Home
                                </a>
                            </li>
                            <li class="breadcrumb-item active text-white" aria-current="page">Accommodations</li>
                        </ol>
                    </nav>
                    <h1 class="display-4 fw-bold mb-3">
                        <i class="fas fa-hotel me-3"></i>Discover Cambodia
                    </h1>
                    <p class="lead mb-0 opacity-90">Find your perfect stay in the Kingdom of Wonder</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="hero-stats bg-dark bg-opacity-20 rounded-3 p-4 backdrop-blur">
                        <div class="row text-center">
                            <div class="col-6">
                                <h3 class="h2 fw-bold">{{ $accommodations->count() }}</h3>
                                <small class="opacity-75">Properties</small>
                            </div>
                            <div class="col-6">
                                <h3 class="h2 fw-bold">{{ $provinces->count() }}</h3>
                                <small class="opacity-75">Provinces</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container py-5">
        <!-- Advanced Search & Filters -->
        <div class="card border-0 shadow-lg mb-5 overflow-hidden">
            <div class="card-header bg-white border-0 py-4">
                <h4 class="fw-bold text-dark mb-0">
                    <i class="fas fa-search text-primary me-2"></i>Find Your Perfect Stay
                </h4>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('accommodations.index') }}" method="GET" id="searchForm">
                    <div class="row g-4">
                        <!-- Main Search -->
                        <div class="col-lg-4">
                            <label class="form-label fw-semibold text-dark">Search Accommodations</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-primary text-white border-primary">
                                    <i class="fas fa-search"></i>
                                </span>
                                <input type="text" 
                                       name="search" 
                                       class="form-control border-primary fs-6" 
                                       placeholder="Hotel name, location, or keyword..." 
                                       value="{{ request('search') }}">
                            </div>
                        </div>

                        <!-- Province Filter -->
                        <div class="col-lg-3">
                            <label class="form-label fw-semibold text-dark">
                                <i class="fas fa-map-marker-alt text-danger me-1"></i>Province
                            </label>
                            <select name="province" class="form-select form-select-lg border-primary fs-6" onchange="this.form.submit()">
                                <option value="">All Provinces</option>
                                @foreach($provinces as $province)
                                <option value="{{ $province->id }}" {{ request('province') == $province->id ? 'selected' : '' }}>
                                    {{ $province->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Price Filter -->
                        <div class="col-lg-2">
                            <label class="form-label fw-semibold text-dark">
                                <i class="fas fa-dollar-sign text-success me-1"></i>Price
                            </label>
                            <select name="price" class="form-select form-select-lg border-primary fs-6" onchange="this.form.submit()">
                                <option value="">Any Price</option>
                                <option value="desc" {{ request('price') == 'desc' ? 'selected' : '' }}>
                                    High to Low
                                </option>
                                <option value="asc" {{ request('price') == 'asc' ? 'selected' : '' }}>
                                    Low to High
                                </option>
                            </select>
                        </div>

                        <!-- Rating Filter -->
                        <div class="col-lg-2">
                            <label class="form-label fw-semibold text-dark">
                                <i class="fas fa-star text-warning me-1"></i>Rating
                            </label>
                            <select name="rating" class="form-select form-select-lg border-primary fs-6" onchange="this.form.submit()">
                                <option value="">Any Rating</option>
                                <option value="5" {{ request('rating') == '5' ? 'selected' : '' }}>
                                    ⭐⭐⭐⭐⭐ Perfect
                                </option>
                                <option value="4" {{ request('rating') == '4' ? 'selected' : '' }}>
                                    ⭐⭐⭐⭐+ Excellent
                                </option>
                                <option value="3" {{ request('rating') == '3' ? 'selected' : '' }}>
                                    ⭐⭐⭐+ Good
                                </option>
                            </select>
                        </div>

                        <!-- Action Buttons -->
                        <div class="col-lg-1">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-search"></i>
                                </button>
                                <a href="{{ route('accommodations.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-sync-alt"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Results Section -->
        @if($accommodations->isEmpty())
            <div class="text-center py-5">
                <div class="empty-state">
                    <i class="fas fa-search display-1 text-muted mb-4"></i>
                    <h3 class="text-muted mb-3">No accommodations found</h3>
                    <p class="text-muted mb-4">Try adjusting your search criteria or browse all properties</p>
                    <a href="{{ route('accommodations.index') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-eye me-2"></i>View All Properties
                    </a>
                </div>
            </div>
        @else
            <!-- Results Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold text-dark">
                    <span class="text-primary">{{ $accommodations->count() }}</span> 
                    Properties Found
                </h3>
                <div class="view-toggle btn-group" role="group">
                    <input type="radio" class="btn-check" name="viewType" id="gridView" autocomplete="off" checked>
                    <label class="btn btn-outline-primary" for="gridView">
                        <i class="fas fa-th-large"></i>
                    </label>
                    <input type="radio" class="btn-check" name="viewType" id="listView" autocomplete="off">
                    <label class="btn btn-outline-primary" for="listView">
                        <i class="fas fa-list"></i>
                    </label>
                </div>
            </div>

            <!-- Accommodations Grid -->
            <div class="row g-4" id="accommodationsGrid">
                @foreach($accommodations as $accommodation)
                <div class="col-12 col-md-6 col-xl-4 accommodation-card">
                    <div class="card h-100 border-0 shadow-lg hover-lift position-relative overflow-hidden">
                        <!-- Image Container -->
                        <div class="position-relative overflow-hidden">
                            <img src="{{ asset('storage/' . $accommodation->image_path) }}" 
                                 class="card-img-top object-fit-cover transition-transform" 
                                 alt="{{ $accommodation->name }}"
                                 style="height: 250px;">
                            
                            <!-- Overlay Badges -->
                            <div class="position-absolute top-0 start-0 p-3">
                                <span class="badge bg-primary bg-opacity-90 backdrop-blur px-3 py-2">
                                    <i class="fas fa-map-marker-alt me-1"></i>{{ $accommodation->province->name }}
                                </span>
                            </div>
                            
                            <div class="position-absolute top-0 end-0 p-3">
                                <span class="badge bg-warning text-dark bg-opacity-90 backdrop-blur px-3 py-2">
                                    <i class="fas fa-star me-1"></i>{{ $accommodation->rating }}/5
                                </span>
                            </div>

                            <!-- Price Badge -->
                            <div class="position-absolute bottom-0 end-0 p-3">
                                <span class="badge bg-success bg-opacity-90 backdrop-blur fs-6 px-3 py-2">
                                    ${{ number_format($accommodation->price_per_night, 0) }}/night
                                </span>
                            </div>
                        </div>
                        
                        <!-- Card Body -->
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold mb-3 text-dark">
                                {{ $accommodation->name }}
                            </h5>
                            
                            <!-- Quick Stats -->
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <div class="d-flex align-items-center text-muted">
                                        <i class="fas fa-star text-warning me-1"></i>
                                        <small>{{ $accommodation->rating }} Rating</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center text-muted">
                                        <i class="fas fa-dollar-sign text-success me-1"></i>
                                        <small>${{ number_format($accommodation->price_per_night) }}/night</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="mb-3">
                                <h6 class="fw-bold text-primary mb-2">
                                    <i class="fas fa-info-circle me-1"></i>About
                                </h6>
                                <p class="text-muted small mb-0">{{ Str::limit($accommodation->description, 100) }}</p>
                            </div>

                            <!-- Travel Tips -->
                            <div class="mb-3">
                                <h6 class="fw-bold text-primary mb-2">
                                    <i class="fas fa-lightbulb me-1"></i>Insider Tips
                                </h6>
                                <p class="text-muted small mb-0">{{ Str::limit($accommodation->tips, 80) }}</p>
                            </div>
                        </div>

                        <!-- Card Footer -->
                        <div class="card-footer bg-transparent border-0 p-4 pt-0">
                            <div class="d-grid">
                                <a href="{{ route('accommodations.show', $accommodation) }}" 
                                   class="btn btn-primary btn-lg">
                                    <i class="fas fa-eye me-2"></i>View Details
                                    <i class="fas fa-arrow-right ms-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination (only show if using paginated results) -->
            @if(method_exists($accommodations, 'links'))
            <div class="d-flex justify-content-center mt-5">
                {{ $accommodations->links() }}
            </div>
            @endif
        @endif
    </div>

    <!-- Enhanced Footer -->
    <!-- <footer class="bg-dark text-white mt-5">
        <div class="container py-5">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5 class="fw-bold mb-3">
                        <i class="fas fa-compass text-primary me-2"></i>Cambodia Travel
                    </h5>
                    <p class="text-light opacity-75 mb-4">
                        Discover the beauty and wonder of Cambodia. From ancient temples to pristine beaches, 
                        find your perfect accommodation for an unforgettable journey.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="#" class="btn btn-outline-light rounded-circle p-2" style="width: 40px; height: 40px;">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="btn btn-outline-light rounded-circle p-2" style="width: 40px; height: 40px;">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="btn btn-outline-light rounded-circle p-2" style="width: 40px; height: 40px;">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="btn btn-outline-light rounded-circle p-2" style="width: 40px; height: 40px;">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-2">
                    <h6 class="fw-bold mb-3">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-light text-decoration-none opacity-75 hover-opacity-100">About Us</a></li>
                        <li class="mb-2"><a href="#" class="text-light text-decoration-none opacity-75 hover-opacity-100">Contact</a></li>
                        <li class="mb-2"><a href="#" class="text-light text-decoration-none opacity-75 hover-opacity-100">Help Center</a></li>
                        <li class="mb-2"><a href="#" class="text-light text-decoration-none opacity-75 hover-opacity-100">Travel Guide</a></li>
                    </ul>
                </div>
                <div class="col-lg-2">
                    <h6 class="fw-bold mb-3">Legal</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-light text-decoration-none opacity-75 hover-opacity-100">Privacy Policy</a></li>
                        <li class="mb-2"><a href="#" class="text-light text-decoration-none opacity-75 hover-opacity-100">Terms of Service</a></li>
                        <li class="mb-2"><a href="#" class="text-light text-decoration-none opacity-75 hover-opacity-100">Cookie Policy</a></li>
                        <li class="mb-2"><a href="#" class="text-light text-decoration-none opacity-75 hover-opacity-100">Disclaimer</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h6 class="fw-bold mb-3">Stay Connected</h6>
                    <p class="text-light opacity-75 mb-3">Get the latest updates on new accommodations and travel deals.</p>
                    <div class="input-group">
                        <input type="email" class="form-control" placeholder="Your email address">
                        <button class="btn btn-primary" type="button">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </div>
            </div>
            <hr class="my-4 opacity-25">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <small class="text-light opacity-75">
                        &copy; 2025 Cambodia Travel. All rights reserved.
                    </small>
                </div>
                <div class="col-md-6 text-md-end">
                    <small class="text-light opacity-75">
                        Made with <i class="fas fa-heart text-danger"></i> for travelers
                    </small>
                </div>
            </div>
        </div>
    </footer> -->
</div>

<style>
/* Custom Styles */
.hover-lift {
    transition: all 0.3s ease;
}

.hover-lift:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15) !important;
}

.transition-transform {
    transition: transform 0.3s ease;
}

.accommodation-card:hover .transition-transform {
    transform: scale(1.05);
}

.backdrop-blur {
    backdrop-filter: blur(10px);
}

.bg-gradient-to-br {
    background: linear-gradient(135deg, #f8fafc 0%, #e0e7ff 100%);
}

.bg-gradient-to-r {
    background: linear-gradient(135deg,rgb(91, 226, 61) 0%,rgb(30, 115, 243) 100%);
}

.hover-opacity-100:hover {
    opacity: 1 !important;
}

.form-select, .form-control {
    transition: all 0.2s ease;
}

.form-select:focus, .form-control:focus {
    border-color: #4f46e5;
    box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.25);
}

.btn-primary {
    background: linear-gradient(135deg,rgb(91, 226, 61) 0%,rgb(30, 115, 243) 100%);
    border: none;
}

.btn-primary:hover {
    background: linear-gradient(135deg,rgb(29, 137, 5) 0%,rgb(2, 69, 170) 100%);
    transform: translateY(-1px);
}

.empty-state i {
    opacity: 0.3;
}

@media (max-width: 768px) {
    .display-4 {
        font-size: 2rem;
    }
    
    .hero-stats {
        margin-top: 2rem;
    }
    
    .col-lg-1 .d-grid {
        flex-direction: row;
    }
}

/* Animation for cards */
.accommodation-card {
    animation: fadeInUp 0.6s ease forwards;
}

.accommodation-card:nth-child(2) { animation-delay: 0.1s; }
.accommodation-card:nth-child(3) { animation-delay: 0.2s; }
.accommodation-card:nth-child(4) { animation-delay: 0.3s; }
.accommodation-card:nth-child(5) { animation-delay: 0.4s; }
.accommodation-card:nth-child(6) { animation-delay: 0.5s; }

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Loading state */
.accommodation-card.loading {
    opacity: 0.7;
    pointer-events: none;
}

/* Custom scrollbar */
::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background: #f1f5f9;
}

::-webkit-scrollbar-thumb {
    background: #4f46e5;
    border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
    background: #3730a3;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-submit form on select changes with loading state
    const selects = document.querySelectorAll('select[onchange]');
    selects.forEach(select => {
        select.addEventListener('change', function() {
            // Add loading state
            document.querySelectorAll('.accommodation-card').forEach(card => {
                card.classList.add('loading');
            });
        });
    });

    // View toggle functionality
    const gridViewBtn = document.getElementById('gridView');
    const listViewBtn = document.getElementById('listView');
    const accommodationsGrid = document.getElementById('accommodationsGrid');

    if (gridViewBtn && listViewBtn && accommodationsGrid) {
        listViewBtn.addEventListener('change', function() {
            if (this.checked) {
                accommodationsGrid.className = 'row g-3';
                document.querySelectorAll('.accommodation-card').forEach(card => {
                    card.className = 'col-12 accommodation-card';
                    const cardElement = card.querySelector('.card');
                    cardElement.classList.add('flex-md-row');
                    const img = cardElement.querySelector('.card-img-top');
                    if (img) {
                        img.style.height = '200px';
                        img.style.width = '300px';
                        img.style.objectFit = 'cover';
                    }
                });
            }
        });

        gridViewBtn.addEventListener('change', function() {
            if (this.checked) {
                accommodationsGrid.className = 'row g-4';
                document.querySelectorAll('.accommodation-card').forEach(card => {
                    card.className = 'col-12 col-md-6 col-xl-4 accommodation-card';
                    const cardElement = card.querySelector('.card');
                    cardElement.classList.remove('flex-md-row');
                    const img = cardElement.querySelector('.card-img-top');
                    if (img) {
                        img.style.height = '250px';
                        img.style.width = '100%';
                    }
                });
            }
        });
    }

    // Smooth scroll for search form
    const searchForm = document.getElementById('searchForm');
    if (searchForm) {
        searchForm.addEventListener('submit', function() {
            setTimeout(() => {
                const resultsSection = document.getElementById('accommodationsGrid');
                if (resultsSection) {
                    resultsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }, 100);
        });
    }
});
</script>
@endsection