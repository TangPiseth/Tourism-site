@extends('layouts.app')

@section('content')
    <div class="min-vh-100 bg-gradient-to-br from-blue-50 to-indigo-100">
        <!-- Hero Section with Image -->
        <div class="position-relative overflow-hidden">
            <img src="{{ asset('storage/' . $accommodation->image_path) }}" class="w-100 object-fit-cover"
                alt="{{ $accommodation->name }}" style="height: 60vh; min-height: 400px;">

            <!-- Gradient Overlay -->
            <div class="position-absolute top-0 start-0 w-100 h-100 bg-gradient-to-b from-transparent to-dark opacity-75">
            </div>

            <!-- Content Overlay -->
            <div class="position-absolute bottom-0 start-0 w-100 text-white p-4">
                <div class="container">
                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb" class="mb-3">
                        <ol class="breadcrumb bg-transparent p-0 mb-0">
                            <li class="breadcrumb-item">
                                <a href="{{ route('accommodations.index') }}"
                                    class="text-white text-decoration-none opacity-75 hover-opacity-100">
                                    <i class="fas fa-hotel me-1"></i>Accommodations
                                </a>
                            </li>
                            <li class="breadcrumb-item active text-white" aria-current="page">{{ $accommodation->name }}
                            </li>
                        </ol>
                    </nav>

                    <!-- Title and badges -->
                    <div class="row align-items-end">
                        <div class="col-lg-8">
                            <h1 class="display-3 fw-bold mb-3">{{ $accommodation->name }}</h1>
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <span class="badge bg-success bg-opacity-90 backdrop-blur fs-6 px-3 py-2">
                                    <i class="fas fa-star me-1"></i>{{ $accommodation->rating }}/5 Rating
                                </span>
                                <span class="badge bg-primary bg-opacity-90 backdrop-blur fs-6 px-3 py-2">
                                    <i class="fas fa-map-marker-alt me-1"></i>{{ $accommodation->province->name }}
                                </span>
                                <span class="badge bg-warning text-dark bg-opacity-90 backdrop-blur fs-6 px-3 py-2">
                                    <i
                                        class="fas fa-dollar-sign me-1"></i>${{ number_format($accommodation->price_per_night, 0) }}/night
                                </span>
                            </div>
                        </div>
                        <div class="col-lg-4 text-lg-end">
                            <a href="{{ route('accommodations.index') }}" class="btn btn-light btn-lg shadow-lg">
                                <i class="fas fa-arrow-left me-2"></i>Back to Accommodations
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="container py-5">
            <div class="row g-5">
                <!-- Left Column - Main Content -->
                <div class="col-lg-8">
                    <!-- Description Card -->
                    <div class="card border-0 shadow-lg mb-5 overflow-hidden">
                        <div class="card-header bg-gradient-primary text-white py-4">
                            <h2 class="h4 fw-bold mb-0">
                                <i class="fas fa-info-circle me-2"></i>About This Accommodation
                            </h2>
                        </div>
                        <div class="card-body p-4">
                            <p class="lead text-muted mb-0 lh-lg">{{ $accommodation->description }}</p>
                        </div>
                    </div>

                    <!-- Travel Tips Card -->
                    <div class="card border-0 shadow-lg mb-5 overflow-hidden">
                        <div class="card-header bg-gradient-success text-white py-4">
                            <h2 class="h4 fw-bold mb-0">
                                <i class="fas fa-lightbulb me-2"></i>Insider Travel Tips
                            </h2>
                        </div>
                        <div class="card-body p-4">
                            <div class="alert alert-info border-0 bg-light">
                                <i class="fas fa-info-circle text-info me-2"></i>
                                <strong>Pro Tips:</strong> Local insights to enhance your stay
                            </div>
                            <p class="mb-0 lh-lg">{{ $accommodation->tips }}</p>
                        </div>
                    </div>

                    <!-- Amenities Card -->
                    <div class="card border-0 shadow-lg mb-5 overflow-hidden">
                        <div class="card-header bg-gradient-info text-white py-4">
                            <h2 class="h4 fw-bold mb-0">
                                <i class="fas fa-list-check me-2"></i>Amenities & Features
                            </h2>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                @foreach(explode(',', $accommodation->amenities) as $amenity)
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center p-3 bg-light rounded-3 hover-lift-sm">
                                            <div class="flex-shrink-0 me-3">
                                                <div class="bg-success rounded-circle p-2" style="width: 40px; height: 40px;">
                                                    <i
                                                        class="fas fa-check text-white d-flex align-items-center justify-content-center h-100"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1">
                                                <span class="fw-semibold text-dark">{{ trim($amenity) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Additional Information Card -->
                    <div class="card border-0 shadow-lg mb-5 overflow-hidden">
                        <div class="card-header bg-gradient-warning text-dark py-4">
                            <h2 class="h4 fw-bold mb-0">
                                <i class="fas fa-exclamation-triangle me-2"></i>Important Information
                            </h2>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <h6 class="fw-bold text-primary mb-2">
                                            <i class="fas fa-clock me-2"></i>Check-in/Check-out
                                        </h6>
                                        <p class="mb-0 text-muted">Standard hotel check-in: 3:00 PM<br>Check-out: 11:00 AM
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <h6 class="fw-bold text-primary mb-2">
                                            <i class="fas fa-credit-card me-2"></i>Payment Methods
                                        </h6>
                                        <p class="mb-0 text-muted">Cash, Credit Cards<br>Online Banking Accepted</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <h6 class="fw-bold text-primary mb-2">
                                            <i class="fas fa-ban me-2"></i>Cancellation Policy
                                        </h6>
                                        <p class="mb-0 text-muted">Free cancellation up to<br>24 hours before check-in</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <h6 class="fw-bold text-primary mb-2">
                                            <i class="fas fa-wifi me-2"></i>Internet Access
                                        </h6>
                                        <p class="mb-0 text-muted">Free WiFi available<br>throughout the property</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Sidebar -->
                <div class="col-lg-4">
                    <!-- Booking Card -->
                    <div class="card border-0 shadow-xl mb-5" style="top: 2rem;">
                        <div class="card-header bg-gradient-primary text-white text-center py-4">
                            <h3 class="h4 fw-bold mb-1">
                                <i class="fas fa-bed me-2"></i>Book Your Stay
                            </h3>
                            <p class="mb-0 opacity-75">Reserve now for the best rates</p>
                        </div>
                        <div class="card-body p-4">
                            <!-- Price Display -->
                            <div class="text-center mb-4">
                                <div class="display-4 fw-bold text-primary">
                                    ${{ number_format($accommodation->price_per_night, 0) }}</div>
                                <small class="text-muted">per night</small>
                            </div>

                            <!-- Quick Facts -->
                            <div class="border rounded-3 p-3 mb-4 bg-light">
                                <div class="row text-center g-3">
                                    <div class="col-4">
                                        <div class="fw-bold text-success fs-4">{{ $accommodation->rating }}</div>
                                        <small class="text-muted">Rating</small>
                                    </div>
                                    <div class="col-8">
                                        <div class="fw-bold text-primary">{{ $accommodation->province->name }}</div>
                                        <small class="text-muted">Province</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-grid gap-2 mb-3">
                                <button class="btn btn-primary btn-lg" onclick="bookNow()">
                                    <i class="fas fa-calendar-check me-2"></i>Book Now
                                </button>
                                <button class="btn btn-outline-primary" onclick="checkAvailability()">
                                    <i class="fas fa-search me-2"></i>Check Availability
                                </button>
                            </div>

                            <!-- Contact Info -->
                            <div class="border-top pt-3">
                                <h6 class="fw-bold mb-2">
                                    <i class="fas fa-phone me-2 text-primary"></i>Need Help?
                                </h6>
                                <p class="small text-muted mb-2">Call our travel experts</p>
                                <a href="tel:+855-12-345-678" class="text-decoration-none fw-bold">+855 12 345 678</a>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Stats Card -->
                    <div class="card border-0 shadow-lg mb-4">
                        <div class="card-header bg-gradient-secondary text-white py-3">
                            <h5 class="fw-bold mb-0">
                                <i class="fas fa-chart-bar me-2"></i>Property Highlights
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="list-group list-group-flush">
                                <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                                    <div>
                                        <i class="fas fa-star text-warning me-2"></i>
                                        <span class="fw-semibold">Guest Rating</span>
                                    </div>
                                    <span class="badge bg-success fs-6">{{ $accommodation->rating }}/5</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                                    <div>
                                        <i class="fas fa-dollar-sign text-success me-2"></i>
                                        <span class="fw-semibold">Nightly Rate</span>
                                    </div>
                                    <span
                                        class="badge bg-primary fs-6">${{ number_format($accommodation->price_per_night, 2) }}</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                                    <div>
                                        <i class="fas fa-map-marker-alt text-danger me-2"></i>
                                        <span class="fw-semibold">Location</span>
                                    </div>
                                    <span class="text-primary fw-bold">{{ $accommodation->province->name }}</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                                    <div>
                                        <i class="fas fa-cogs text-info me-2"></i>
                                        <span class="fw-semibold">Amenities</span>
                                    </div>
                                    <span
                                        class="badge bg-info fs-6">{{ count(explode(',', $accommodation->amenities)) }}+</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Share Card -->
                    <div class="card border-0 shadow-lg">
                        <div class="card-body p-4 text-center">
                            <h6 class="fw-bold mb-3">
                                <i class="fas fa-share-alt me-2 text-primary"></i>Share This Property
                            </h6>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="#" class="btn btn-outline-primary btn-sm rounded-circle"
                                    style="width: 40px; height: 40px;">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="#" class="btn btn-outline-info btn-sm rounded-circle"
                                    style="width: 40px; height: 40px;">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="#" class="btn btn-outline-success btn-sm rounded-circle"
                                    style="width: 40px; height: 40px;">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                                <a href="#" class="btn btn-outline-danger btn-sm rounded-circle"
                                    style="width: 40px; height: 40px;">
                                    <i class="fas fa-link"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card border-0 shadow-lg mb-5">
                <div class="card-header bg-gradient-purple text-white py-4">
                    <h2 class="h3 fw-bold mb-0">
                        <i class="fas fa-star me-2"></i>Visitor Reviews
                    </h2>
                </div>
                <div class="card-body p-4">
                    <!-- Average Rating -->
                    <div class="d-flex align-items-center mb-4">
                        <div class="display-4 fw-bold me-3">
                            {{ number_format($avgRating, 1) }}
                        </div>
                        <div>
                            <div class="star-rating mb-1">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= floor($avgRating))
                                        <i class="fas fa-star text-warning"></i>
                                    @elseif($i - 0.5 <= $avgRating)
                                        <i class="fas fa-star-half-alt text-warning"></i>
                                    @else
                                        <i class="far fa-star text-warning"></i>
                                    @endif
                                @endfor
                            </div>
                            <p class="mb-0">Based on {{ $reviewCount }} reviews</p>
                        </div>
                    </div>

                    <!-- Reviews -->
                    <div class="row g-4">
                        @foreach($reviews as $review)
                            <div class="col-md-6">
                                <div class="border rounded-3 p-4 h-100 hover-lift-sm">
                                    <div class="d-flex justify-content-between mb-3">
                                        <div>
                                            <h5 class="fw-bold mb-0">{{ $review->user_name }}</h5>
                                            <div class="star-rating small">
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($i <= $review->rating)
                                                        <i class="fas fa-star text-warning"></i>
                                                    @else
                                                        <i class="far fa-star text-warning"></i>
                                                    @endif
                                                @endfor
                                            </div>
                                        </div>
                                        <div class="text-muted small">{{ $review->created_at->format('M d, Y') }}</div>
                                    </div>
                                    <p class="mb-0">{{ $review->content }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($reviewCount === 0)
                        <div class="text-center py-5">
                            <i class="fas fa-comment-slash text-muted fa-3x mb-3"></i>
                            <h4 class="text-muted">No reviews yet</h4>
                            <p class="text-muted">Be the first to share your experience!</p>
                        </div>
                    @endif
                </div>
            </div>
            <!-- Map Section -->
            <div class="row mb-6">
                <div class="col-12">
                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15635.54107983515!2d104.91741956875057!3d11.562395792680388!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x310951add5e4cdd3%3A0x6f9ac7b3c5137f86!2sPhnom%20Penh!5e0!3m2!1sen!2skh!4v1717143162075!5m2!1sen!2skh" 
                                class="w-100" 
                                height="450" 
                                style="border:0;" 
                                allowfullscreen="" 
                                loading="lazy" 
                                referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>

    <style>
        /* Custom Styles */
        /* Add to your existing styles */
        .bg-gradient-purple {
            background: linear-gradient(45deg, #8b5cf6, #a855f7);
        }

        .star-rating {
            color: #e2e8f0;
            font-size: 1.25rem;
        }

        .star-rating.small {
            font-size: 0.875rem;
        }

        .hover-lift-sm {
            transition: transform 0.2s ease;
        }

        .hover-lift-sm:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .bg-gradient-purple {
            background: linear-gradient(45deg, #8b5cf6, #a855f7);
        }

        .star-rating {
            color: #e2e8f0;
            font-size: 1.25rem;
        }

        .star-rating.small {
            font-size: 0.875rem;
        }

        .bg-gradient-to-br {
            background: linear-gradient(135deg, #f8fafc 0%, #e0e7ff 100%);
        }

        .bg-gradient-to-b {
            background: linear-gradient(to bottom, transparent 0%, rgba(0, 0, 0, 0.8) 100%);
        }

        .bg-gradient-primary {
            background: linear-gradient(45deg, #4f46e5, #7c3aed);
        }

        .bg-gradient-success {
            background: linear-gradient(45deg, #059669, #10b981);
        }

        .bg-gradient-info {
            background: linear-gradient(45deg, #0891b2, #06b6d4);
        }

        .bg-gradient-warning {
            background: linear-gradient(45deg, #f59e0b, #f97316);
        }

        .bg-gradient-secondary {
            background: linear-gradient(45deg, #6b7280, #9ca3af);
        }

        .backdrop-blur {
            backdrop-filter: blur(10px);
        }

        .hover-opacity-100:hover {
            opacity: 1 !important;
        }

        .hover-lift-sm {
            transition: transform 0.2s ease;
        }

        .hover-lift-sm:hover {
            transform: translateY(-2px);
        }

        .card {
            transition: all 0.3s ease;
        }

        .sticky-top {
            transition: all 0.3s ease;
        }

        @media (max-width: 768px) {
            .display-3 {
                font-size: 2.5rem;
            }

            .sticky-top {
                position: relative !important;
                top: auto !important;
            }
        }

        /* Loading animation */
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

        .card {
            animation: fadeInUp 0.6s ease forwards;
        }

        .card:nth-child(2) {
            animation-delay: 0.1s;
        }

        .card:nth-child(3) {
            animation-delay: 0.2s;
        }

        .card:nth-child(4) {
            animation-delay: 0.3s;
        }

        /* Button hover effects */
        .btn {
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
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
        function bookNow() {
            // Add your booking logic here
            alert('Booking functionality would be implemented here!\n\nProperty: {{ $accommodation->name }}\nPrice: ${{ number_format($accommodation->price_per_night, 2) }}/night');
        }

        function checkAvailability() {
            // Add your availability check logic here
            alert('Availability check would be implemented here!\n\nProperty: {{ $accommodation->name }}\nLocation: {{ $accommodation->province->name }}');
        }

        // Smooth scroll for anchor links
        document.addEventListener('DOMContentLoaded', function () {
            // Add scroll spy functionality for sticky sidebar
            const sidebar = document.querySelector('.sticky-top');
            if (sidebar) {
                window.addEventListener('scroll', function () {
                    const scrolled = window.pageYOffset;
                    const parallax = scrolled * 0.1;
                    sidebar.style.transform = `translateY(${parallax}px)`;
                });
            }

            // Copy link functionality
            const linkButton = document.querySelector('.fa-link').parentElement;
            if (linkButton) {
                linkButton.addEventListener('click', function (e) {
                    e.preventDefault();
                    navigator.clipboard.writeText(window.location.href).then(function () {
                        alert('Link copied to clipboard!');
                    });
                });
            }
        });
    </script>
@endsection