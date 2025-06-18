@auth
<nav class="navbar navbar-expand-lg navbar-dark bg-primary-gradient py-3 fixed-top" style="z-index: 1030; transition: all 0.3s ease;">
    <div class="container">
        <!-- Brand/Logo with Image -->
        <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
            <span class="ms-2 fw-bold fs-4">Cambodia Travel</span>
        </a>

        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler" type="button" 
                data-bs-toggle="collapse" 
                data-bs-target="#mainNav" 
                aria-controls="mainNav" 
                aria-expanded="false" 
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation Content -->
        <div class="collapse navbar-collapse" id="mainNav">
            <!-- Main Navigation -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item mx-2">
                    <a class="nav-link d-flex align-items-center @if(request()->routeIs('provinces.*')) active @endif" 
                       href="{{ route('provinces.index') }}">
                        <i class="fas fa-map-marked-alt me-2"></i>
                        <span class="fw-medium">Provinces</span>
                    </a>
                </li>
                <li class="nav-item mx-2">
                    <a class="nav-link d-flex align-items-center @if(request()->routeIs('accommodations.*')) active @endif" 
                       href="{{ route('accommodations.index') }}">
                        <i class="fas fa-bed me-2"></i>
                        <span class="fw-medium">Stays</span>
                    </a>
                </li>
                <li class="nav-item mx-2">
                    <a class="nav-link d-flex align-items-center @if(request()->routeIs('attractions.*')) active @endif" 
                       href="{{ route('attractions.index') }}">
                        <i class="fas fa-camera-retro me-2"></i>
                        <span class="fw-medium">Attractions</span>
                    </a>
                </li>
            </ul>

            <!-- Secondary Navigation -->
            <div class="d-flex align-items-center gap-4">
                <ul class="navbar-nav">
                    <li class="nav-item mx-2">
                        <a class="nav-link d-flex align-items-center @if(request()->routeIs('about')) active @endif" 
                           href="{{ route('about') }}">
                            <i class="fas fa-info-circle me-2"></i>
                            <span class="fw-medium">About</span>
                        </a>
                    </li>
                    <li class="nav-item mx-2">
                        <a class="nav-link d-flex align-items-center @if(request()->routeIs('contact')) active @endif" 
                           href="{{ route('contact') }}">
                            <i class="fas fa-address-book me-2"></i>
                            <span class="fw-medium">Contact</span>
                        </a>
                    </li>
                </ul>

                <!-- Auth Section -->
                <div class="border-start ps-4 ms-2">
                    @auth
                    <div class="d-flex align-items-center gap-3">
                        <div class="text-white d-flex align-items-center">
                            <i class="fas fa-user-circle me-2"></i>
                            <span class="fw-medium">{{ Auth::user()->name }}</span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" 
                                    class="btn btn-success btn-sm py-1 px-3 mt-1">
                                <i class="fas fa-sign-out-alt"></i>
                                Logout
                            </button>
                        </form>
                    </div>
                    @else
                    <div class="d-flex gap-2">
                        <a href="{{ route('login') }}" 
                           class="btn btn-outline-light btn-sm">
                            <i class="fas fa-sign-in-alt me-2"></i>
                            Login
                        </a>
                        <a href="{{ route('register') }}" 
                           class="btn btn-light btn-sm">
                            <i class="fas fa-user-plus me-2"></i>
                            Register
                        </a>
                    </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</nav>

<style>
    .navbar-glass {
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    background: rgba(30, 115, 243, 0.7) !important;
    box-shadow: none !important;
}
    .bg-primary-gradient {
        background-color:rgba(0, 0, 0, 0.22) !important;
        
    }
    
    .nav-link {
        transition: all 0.3s ease;
        border-radius: 8px;
        padding: 8px 15px !important;
    }
    
    .nav-link:hover,
    .nav-link.active {
        background: rgba(255, 255, 255, 0.01) !important;
        transform: translateY(-1px);
    }
    
    .navbar-brand img {
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.03);
    }
</style>

<script>
    // Add this to your existing script
// Navbar glass effect on scroll
const navbar = document.querySelector('nav.navbar');
if (navbar) {
    window.addEventListener('scroll', function() {
        if (window.scrollY > 10) {
            navbar.classList.add('navbar-glass');
        } else {
            navbar.classList.remove('navbar-glass');
        }
    });
    
    // Initialize on load if already scrolled
    if (window.scrollY > 10) {
        navbar.classList.add('navbar-glass');
    }
}
</script>
@endauth