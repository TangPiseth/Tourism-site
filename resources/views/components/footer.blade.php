<!-- resources/views/components/footer.blade.php -->
<footer class="bg-dark text-white">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-4">
                <h5 class="fw-bold mb-3">
                    <i class="fas fa-compass text-primary me-2"></i>Cambodia Travel
                </h5>
                <p class="text-light opacity-75 mb-4">
                    Discover the beauty and wonder of Cambodia. From ancient temples to pristine beaches, 
                    explore unforgettable attractions and create memories that last a lifetime.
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
                <h6 class="fw-bold mb-3">Explore</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ route('attractions.index') }}" class="text-light text-decoration-none opacity-75 hover-opacity-100">Top Attractions</a></li>
                    <li class="mb-2"><a href="{{ route('provinces.index') }}" class="text-light text-decoration-none opacity-75 hover-opacity-100">Provinces</a></li>
                    <li class="mb-2"><a href="{{ route('accommodations.index') }}" class="text-light text-decoration-none opacity-75 hover-opacity-100">Stays</a></li>
                    <li class="mb-2"><a href="#" class="text-light text-decoration-none opacity-75 hover-opacity-100">Natural Wonders</a></li>
                </ul>
            </div>
            <div class="col-lg-2">
                <h6 class="fw-bold mb-3">Support</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#" class="text-light text-decoration-none opacity-75 hover-opacity-100">Help Center</a></li>
                    <li class="mb-2"><a href="{{ route('contact') }}" class="text-light text-decoration-none opacity-75 hover-opacity-100">Contact Us</a></li>
                    <li class="mb-2"><a href="#" class="text-light text-decoration-none opacity-75 hover-opacity-100">Travel Guide</a></li>
                    <li class="mb-2"><a href="#" class="text-light text-decoration-none opacity-75 hover-opacity-100">Safety Tips</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h6 class="fw-bold mb-3">Stay Updated</h6>
                <p class="text-light opacity-75 mb-3">Get the latest updates on new attractions and travel insights.</p>
                <div class="input-group mb-3">
                    <input type="email" class="form-control" placeholder="Your email address">
                    <button class="btn btn-primary" type="button">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
                <div class="d-flex gap-2">
                    <span class="badge bg-primary">New Attractions</span>
                    <span class="badge bg-success">Travel Deals</span>
                    <span class="badge bg-warning text-dark">Events</span>
                </div>
            </div>
        </div>
        <hr class="my-4 opacity-25">
        <div class="row align-items-center">
            <div class="col-md-6">
                <small class="text-light opacity-75">
                    &copy; {{ now()->year }} Cambodia Travel. All rights reserved.
                </small>
            </div>
            <div class="col-md-6 text-md-end">
                <small class="text-light opacity-75">
                    Made with <i class="fas fa-heart text-danger"></i> for adventurers
                </small>
            </div>
        </div>
    </div>
</footer>