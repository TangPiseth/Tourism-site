<x-app-layout>
    <x-slot name="header">
        <!-- Gradient Navigation -->
            <div class="user-info-banner mb-4 p-3 rounded-3 d-flex justify-content-end align-items-center mt-3">
                <div class="user-timestamp text-end text-muted">
                    <small class="d-block"><span class="fw-medium"></span></small>
                    <small class="d-block"><span class="fw-medium"></span></small>
                </div>
            </div>

        <!-- Luxurious Contact Content -->
        <div class="container mt-5">
            <!-- Hero Contact Section -->
            <div class="row align-items-center mb-6">
                <div class="col-12">
                    <div class="position-relative rounded-4 overflow-hidden shadow-lg">
                        <img src="{{ asset('images/review/call.jpg') }}" 
                             class="img-fluid w-100" 
                             alt="Contact Header"
                             style="height: 400px; object-fit: cover;">
                        <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center bg-dark-overlay">
                            <div class="text-center text-white">
                                <h1 class="display-4 fw-bold mb-3">Your Gateway to Cambodia</h1>
                                <p class="lead">We're here to make your journey extraordinary</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Channels Grid -->
            <div class="row mb-6 g-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-lg h-100 rounded-4 hover-scale">
                        <div class="card-body p-4 text-center">
                            <div class="icon-wrapper bg-success-gradient rounded-circle mb-4 mx-auto">
                                <i class="fas fa-map-marker-alt text-white fs-3"></i>
                            </div>
                            <h3 class="fw-bold mb-3">Headquarters</h3>
                            <p class="text-muted mb-0">
                                123 Riverside Road<br>
                                Phnom Penh, RUPP, Cambodia
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-lg h-100 rounded-4 hover-scale">
                        <div class="card-body p-4 text-center">
                            <div class="icon-wrapper bg-success-gradient rounded-circle mb-4 mx-auto">
                                <i class="fas fa-phone-alt text-white fs-3"></i>
                            </div>
                            <h3 class="fw-bold mb-3">Direct Line</h3>
                            <p class="text-muted mb-1">+855 12 345 678</p>
                            <p class="text-muted mb-0">Mon-Fri: 8AM - 6PM ICT</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-lg h-100 rounded-4 hover-scale">
                        <div class="card-body p-4 text-center">
                            <div class="icon-wrapper bg-success-gradient rounded-circle mb-4 mx-auto">
                                <i class="fas fa-envelope text-white fs-3"></i>
                            </div>
                            <h3 class="fw-bold mb-3">Digital Support</h3>
                            <p class="text-muted mb-0">
                                <a href="mailto:contact@cambodiatravel.com" class="text-decoration-none text-success">
                                    contact@cambodiatravel.com
                                </a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form Section -->
            <div class="row mb-6">
                <div class="col-12">
                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                        <div class="row g-0">
                            <div class="col-md-6 d-none d-md-block">
                                <img src="{{ asset('images/review/calling.jpg') }}"
                                     class="img-fluid h-100 w-100 object-fit-cover" 
                                     alt="Contact Visual">
                            </div>
                            <div class="col-md-6">
                                <div class="card-body p-4 p-lg-5">
                                    <h2 class="fw-bold mb-4">Send Us a Message</h2>
                                    <form>
                                        <div class="mb-4">
                                            <label class="form-label fw-bold">Your Name</label>
                                            <input type="text" class="form-control form-control-lg rounded-3" 
                                                   placeholder="Kdey Piseth">
                                        </div>
                                        <div class="mb-4">
                                            <label class="form-label fw-bold">Email Address</label>
                                            <input type="email" class="form-control form-control-lg rounded-3" 
                                                   placeholder="name@example.com">
                                        </div>
                                        <div class="mb-4">
                                            <label class="form-label fw-bold">Message</label>
                                            <textarea class="form-control form-control-lg rounded-3" 
                                                      rows="4" 
                                                      placeholder="Your inquiry..."></textarea>
                                        </div>
                                        <div class="d-grid">
                                            <button class="btn btn-success btn-lg rounded-pill py-3">
                                                <i class="fas fa-paper-plane me-2"></i>Send Message
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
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
    </x-slot>

    <style>
        .bg-dark-overlay {
            background: rgba(0, 0, 0, 0.4);
        }
        
        .icon-wrapper {
            width: 70px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .hover-scale {
            transition: transform 0.3s ease;
        }
        
        .hover-scale:hover {
            transform: translateY(-5px);
        }
        
        .bg-success-gradient {
            background: linear-gradient(135deg, rgb(58, 176, 93) 0%, rgb(48, 122, 197) 100%);
        }
        
        .form-control {
            border: 2px solid #e2e8f0;
        }
        
        .form-control:focus {
            border-color: #3ab05d;
            box-shadow: 0 0 0 3px rgba(58, 176, 93, 0.25);
        }
    </style>
</x-app-layout>