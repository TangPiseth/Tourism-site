<x-app-layout>
    <x-slot name="header">
        <!-- Hero Section - Redesigned with parallax effect -->
        <section class="hero-section">
            <div class="hero-overlay"></div>
            <div class="container position-relative z-3">
                <div class="row min-vh-100 align-items-center">
                    <div class="col-lg-9 col-xl-7 mx-auto text-center hero-content">
                        <span class="hero-badge">Authentic Experiences</span>
                        <h1 class="hero-title">Discover the Kingdom<br>of <span class="text-accent">Wonder</span></h1>
                        <p class="hero-subtitle">
                            Journey through Cambodia's ancient temples, pristine beaches, and vibrant cities while 
                            immersing yourself in the warmth of authentic Khmer hospitality.
                        </p>
                        <div class="hero-buttons">
                            <a href="{{ route('attractions.index') }}" class="btn btn-hero btn-hero-primary">
                                <i class="fas fa-compass me-2"></i>
                                Explore Attractions
                            </a>
                            <a href="{{ route('accommodations.index') }}" class="btn btn-hero btn-hero-secondary">
                                <i class="fas fa-bed me-2"></i>
                                Find Perfect Stays
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="hero-scroll-indicator">
                    <div class="mouse">
                        <div class="wheel"></div>
                    </div>
                    <div>
                        <span class="scroll-arrow"></span>
                        <span class="scroll-arrow"></span>
                        <span class="scroll-arrow"></span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Dashboard Content - Visual upgrade -->
        <div class="container mt-5">
            <!-- Main Section Navigation Cards - Redesigned with hover effects -->
            <div class="row mb-6" id="main-sections">
                <div class="col-12 mb-5 text-center">
                    <span class="section-tag">Experience Cambodia</span>
                    <h2 class="section-title">Your Journey Begins Here</h2>
                    <p class="section-subtitle">Explore our carefully curated highlights designed for unforgettable adventures</p>
                </div>

                <!-- Accommodations Card - Enhanced visuals -->
                <div class="col-lg-4 mb-4">
                    <div class="feature-card">
                        <div class="feature-card-media">
                            <img src="{{ asset('images/accommodation/acco-dash.jpg') }}" class="feature-card-img" alt="Luxury Accommodations">
                            <div class="feature-card-overlay"></div>
                            <div class="feature-card-icon">
                                <i class="fas fa-hotel"></i>
                            </div>
                        </div>
                        <div class="feature-card-body">
                            <h3 class="feature-card-title">Accommodations</h3>
                            <p class="feature-card-text">Discover luxury resorts, boutique hotels, and authentic homestays across Cambodia.</p>
                            <a href="{{ route('accommodations.index') }}" class="feature-card-link">
                                Find Your Stay <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Provinces Card - Enhanced visuals -->
                <div class="col-lg-4 mb-4">
                    <div class="feature-card">
                        <div class="feature-card-media">
                            <img src="{{ asset('images/province/prov-dash.jpg') }}" class="feature-card-img" alt="Cambodia Provinces">
                            <div class="feature-card-overlay"></div>
                            <div class="feature-card-icon">
                                <i class="fas fa-map-marked-alt"></i>
                            </div>
                        </div>
                        <div class="feature-card-body">
                            <h3 class="feature-card-title">Provinces</h3>
                            <p class="feature-card-text">Explore each unique region from the temple-lined Siem Reap to coastal Sihanoukville.</p>
                            <a href="{{ route('provinces.index') }}" class="feature-card-link">
                                Explore Regions <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Attractions Card - Enhanced visuals -->
                <div class="col-lg-4 mb-4">
                    <div class="feature-card">
                        <div class="feature-card-media">
                            <img src="{{ asset('images/attraction/attra-dash.jpg') }}" class="feature-card-img" alt="Cambodia Attractions">
                            <div class="feature-card-overlay"></div>
                            <div class="feature-card-icon">
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                        <div class="feature-card-body">
                            <h3 class="feature-card-title">Attractions</h3>
                            <p class="feature-card-text">Discover ancient temples, pristine beaches, lush jungles, and cultural experiences.</p>
                            <a href="{{ route('attractions.index') }}" class="feature-card-link">
                                View Highlights <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Featured Experience - Reimagined with modern card design -->
            <div class="row mb-6">
                <div class="col-12 mb-4">
                    <span class="section-tag">Limited Time Offer</span>
                    <h2 class="section-title">Featured Experience</h2>
                </div>
                <div class="col-12">
                    <div class="featured-experience">
                        <div class="featured-experience-image">
                            <img src="{{ asset('images/attraction/angkor-wat.jpg') }}" alt="Angkor Wat at sunrise">
                        </div>
                        <div class="featured-experience-content">
                            <div class="featured-badge-container">
                                <span class="featured-badge">Featured</span>
                                <span class="limited-badge">Limited Time</span>
                            </div>
                            <h3 class="featured-title">Sunrise at Angkor Wat</h3>
                            <p class="featured-description">Experience the magic of Angkor Wat at sunrise with a private guide, away from the crowds. This exclusive tour includes temple exploration, traditional breakfast, and insider knowledge.</p>
                            
                            <div class="featured-highlights">
                                <div class="featured-highlight">
                                    <i class="fas fa-clock"></i>
                                    <span>5 Hours</span>
                                </div>
                                <div class="featured-highlight">
                                    <i class="fas fa-users"></i>
                                    <span>Private Tour</span>
                                </div>
                                <div class="featured-highlight">
                                    <i class="fas fa-language"></i>
                                    <span>English Guide</span>
                                </div>
                            </div>
                            
                            <div class="featured-footer">
                                <div class="featured-rating">
                                    <div class="stars">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                    <span class="rating-text">4.9 (128 reviews)</span>
                                </div>
                                <div class="featured-price">
                                    <span class="price-label">From</span>
                                    <span class="price-value">$37</span>
                                </div>
                            </div>
                            
                            <a href="{{ route('accommodations.index') }}" class="featured-cta-button">
                                <i class="fas fa-ticket-alt me-2"></i> Book This Experience
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Travel Inspiration Section - New visual style -->
            <div class="row mb-6">
                <div class="col-12 mb-5 text-center">
                    <span class="section-tag">Ideas For You</span>
                    <h2 class="section-title">Travel Inspiration</h2>
                    <p class="section-subtitle">Discover unique experiences and hidden gems across Cambodia</p>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="inspiration-card">
                        <div class="inspiration-card-image">
                            <img src="https://trusteddmc.com/UserFiles/image/Experiences/Content/Koh-Rong-Cambodia(1).jpg" alt="Beach Paradise">
                        </div>
                        <div class="inspiration-card-content">
                            <span class="inspiration-tag coastal">Coastal</span>
                            <h4 class="inspiration-title">Tropical Island Getaways</h4>
                            <p class="inspiration-text">Explore Cambodia's pristine islands with crystal clear waters and white sandy beaches.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="inspiration-card">
                        <div class="inspiration-card-image">
                            <img src="https://tripjive.com/wp-content/uploads/2024/01/must-try-Khmer-dishes-1024x585.jpg" alt="Cultural Experience">
                        </div>
                        <div class="inspiration-card-content">
                            <span class="inspiration-tag cultural">Cultural</span>
                            <h4 class="inspiration-title">Traditional Khmer Cuisine</h4>
                            <p class="inspiration-text">Discover authentic Cambodian flavors through cooking classes and food tours.</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="inspiration-card">
                        <div class="inspiration-card-image">
                            <img src="https://th.bing.com/th/id/OIP.U2jzCeKIO3yFGVpVB4g0JwHaFj?r=0&rs=1&pid=ImgDetMain" alt="Wildlife Adventure">
                        </div>
                        <div class="inspiration-card-content">
                            <span class="inspiration-tag nature">Nature</span>
                            <h4 class="inspiration-title">Wildlife & Ecotourism</h4>
                            <p class="inspiration-text">Experience Cambodia's diverse ecosystems in protected national parks.</p>
            
                        </div>
                    </div>
                </div>
            </div>

            <!-- User Stats Section - Visual redesign -->
            <div class="row mb-6">
                <div class="col-12 mb-5">
                    <span class="section-tag">Personal Dashboard</span>
                    <h2 class="section-title">Your Travel Journey</h2>
                </div>
                
                <div class="col-12">
                    <div class="stats-container">
                        <div class="stat-card destinations">
                            <div class="stat-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="stat-content">
                                <h3 class="stat-value">8</h3>
                                <p class="stat-label">Destinations Visited</p>
                            </div>
                        </div>
                        
                        <div class="stat-card experiences">
                            <div class="stat-icon">
                                <i class="fas fa-ticket-alt"></i>
                            </div>
                            <div class="stat-content">
                                <h3 class="stat-value">24</h3>
                                <p class="stat-label">Experiences Booked</p>
                            </div>
                        </div>
                        
                        <div class="stat-card trips">
                            <div class="stat-icon">
                                <i class="fas fa-suitcase"></i>
                            </div>
                            <div class="stat-content">
                                <h3 class="stat-value">5</h3>
                                <p class="stat-label">Upcoming Trips</p>
                            </div>
                        </div>
                        
                        <div class="stat-card favorites">
                            <div class="stat-icon">
                                <i class="fas fa-heart"></i>
                            </div>
                            <div class="stat-content">
                                <h3 class="stat-value">12</h3>
                                <p class="stat-label">Saved Favorites</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity - Timeline redesign -->
            <div class="row mb-6">
                <div class="col-12 mb-5">
                    <span class="section-tag">Your Activities</span>
                    <h2 class="section-title">Recent Activity</h2>
                </div>

                <div class="col-12">
                    <div class="activity-timeline">
                        <div class="activity-item">
                            <div class="activity-icon booking">
                                <i class="fas fa-hotel"></i>
                            </div>
                            <div class="activity-content">
                                <h4 class="activity-title">You booked <span>Luxury Villa in Siem Reap</span></h4>
                                <p class="activity-time">2 days ago</p>
                            </div>
                        </div>
                        
                        <div class="activity-item">
                            <div class="activity-icon favorite">
                                <i class="fas fa-star"></i>
                            </div>
                            <div class="activity-content">
                                <h4 class="activity-title">You saved <span>Bokor Mountain Hiking Tour</span> to favorites</h4>
                                <p class="activity-time">4 days ago</p>
                            </div>
                        </div>
                        
                        <div class="activity-item">
                            <div class="activity-icon visit">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="activity-content">
                                <h4 class="activity-title">You explored <span>Battambang Province</span></h4>
                                <p class="activity-time">1 week ago</p>
                            </div>
                        </div>
                        
                        <div class="activity-item">
                            <div class="activity-icon review">
                                <i class="fas fa-utensils"></i>
                            </div>
                            <div class="activity-content">
                                <h4 class="activity-title">You reviewed <span>Phnom Penh Food Tour</span></h4>
                                <p class="activity-time">10 days ago</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Redesigned Footer -->
            <footer class="site-footer">
                <div class="footer-main">
                    <div class="footer-brand">
                        <div class="footer-logo">
                            <i class="fas fa-compass"></i>
                        </div>
                        <h5 class="footer-title">Cambodia Travel</h5>
                        <p class="footer-tagline">Discover the beauty and wonder of Cambodia</p>
                        <div class="footer-social">
                            <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        </div>
                    </div>
                    
                    <div class="footer-links">
                        <ul>
                            <li><a href="#">About</a></li>
                            <li><a href="#">Contact</a></li>
                            <li><a href="#">Privacy</a></li>
                            <li><a href="#">Terms</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="footer-copyright">
                    <p>&copy; 2025 Cambodia Travel. All rights reserved.</p>
                    <p class="user-info">Logged in as: {{ Auth::user()->name }} | {{ now()->format('Y-m-d') }}</p>
                </div>
            </footer>
        </div>

        <style>
            /* Global Styles & Variables */
            :root {
                --color-primary: #10b981;
                --color-primary-light: rgba(16, 185, 129, 0.1);
                --color-secondary: #0f172a;
                --color-accent: #f59e0b;
                --color-accent-light: rgba(245, 158, 11, 0.1);
                --color-success: #10b981;
                --color-info: #3b82f6;
                --color-warning: #f59e0b;
                --color-danger: #ef4444;
                --color-light: #f8fafc;
                --color-dark: #0f172a;
                --color-gray: #64748b;
                --color-gray-light: #e2e8f0;
                
                --transition-fast: 0.3s;
                --transition-medium: 0.5s;
                --transition-slow: 0.8s;
                
                --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
                --shadow-md: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
                --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
                --shadow-focus: 0 0 0 3px rgba(16, 185, 129, 0.25);
                
                --radius-sm: 0.375rem;
                --radius-md: 0.75rem;
                --radius-lg: 1.5rem;
                --radius-full: 9999px;
            }
            
            body {
                font-family: 'Inter', sans-serif;
                color: var(--color-dark);
                overflow-x: hidden;
            }
            
            /* Section styling */
            .section-tag {
                display: inline-block;
                padding: 0.35rem 1rem;
                background-color: var(--color-primary-light);
                color: var(--color-primary);
                font-weight: 600;
                font-size: 0.875rem;
                border-radius: var(--radius-full);
                margin-bottom: 1rem;
                text-transform: uppercase;
                letter-spacing: 1px;
            }
            
            .section-title {
                font-size: 2.5rem;
                font-weight: 800;
                margin-bottom: 1rem;
                color: var(--color-secondary);
            }
            
            .section-subtitle {
                color: var(--color-gray);
                font-size: 1.125rem;
                max-width: 700px;
                margin: 0 auto;
            }
            
            .mb-6 {
                margin-bottom: 5rem;
            }
            
            /* Hero Section */
            .hero-section {
                min-height: 100vh;
                background: url('https://images.unsplash.com/photo-1596306499317-8490232098fa?auto=format&q=80') center/cover no-repeat;
                display: flex;
                align-items: center;
                position: relative;
                overflow: hidden;
            }
            
            .hero-overlay {
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: linear-gradient(135deg, rgba(15, 23, 42, 0.95), rgba(15, 23, 42, 0.7));
                z-index: 1;
            }
            
            .hero-content {
                position: relative;
                z-index: 10;
                color: white;
                animation: fadeInUp 1s ease-out;
            }
            
            .hero-badge {
                display: inline-block;
                padding: 0.5rem 1.5rem;
                background-color: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(10px);
                border-radius: var(--radius-full);
                font-size: 0.875rem;
                font-weight: 500;
                color: var(--color-light);
                margin-bottom: 1.5rem;
                border: 1px solid rgba(255, 255, 255, 0.2);
                transform: translateY(20px);
                opacity: 0;
                animation: fadeInUp 0.8s 0.2s forwards ease-out;
            }
            
            .hero-title {
                font-size: 5rem;
                font-weight: 900;
                line-height: 1.1;
                margin-bottom: 1.5rem;
                text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
                transform: translateY(20px);
                opacity: 0;
                animation: fadeInUp 0.8s 0.4s forwards ease-out;
            }
            
            .text-accent {
                color: var(--color-accent);
            }
            
            .hero-subtitle {
                font-size: 1.25rem;
                font-weight: 400;
                margin-bottom: 2.5rem;
                max-width: 700px;
                margin-left: auto;
                margin-right: auto;
                line-height: 1.6;
                transform: translateY(20px);
                opacity: 0;
                animation: fadeInUp 0.8s 0.6s forwards ease-out;
            }
            
            .hero-buttons {
                display: flex;
                flex-wrap: wrap;
                gap: 1rem;
                justify-content: center;
                transform: translateY(20px);
                opacity: 0;
                animation: fadeInUp 0.8s 0.8s forwards ease-out;
            }
            
            .btn-hero {
                padding: 1rem 2rem;
                font-size: 1rem;
                font-weight: 600;
                border-radius: var(--radius-full);
                transition: all var(--transition-fast);
                position: relative;
                overflow: hidden;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                min-width: 200px;
            }
            
            .btn-hero::after {
                content: "";
                position: absolute;
                top: 50%;
                left: 50%;
                width: 0;
                height: 0;
                background: rgba(255, 255, 255, 0.2);
                border-radius: 50%;
                transform: translate(-50%, -50%);
                transition: width 0.6s, height 0.6s;
            }
            
            .btn-hero:hover::after {
                width: 300px;
                height: 300px;
            }
            
            .btn-hero-primary {
                background-color: var(--color-primary);
                color: white;
                box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);
            }
            
            .btn-hero-primary:hover {
                background-color: var(--color-primary);
                color: white;
                box-shadow: 0 15px 25px rgba(16, 185, 129, 0.4);
                transform: translateY(-3px);
            }
            
            .btn-hero-secondary {
                background-color: transparent;
                color: white;
                border: 2px solid rgba(255, 255, 255, 0.3);
                backdrop-filter: blur(10px);
            }
            
            .btn-hero-secondary:hover {
                border-color: white;
                color: white;
                transform: translateY(-3px);
                box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
            }
            
            .hero-scroll-indicator {
                position: absolute;
                bottom: 40px;
                left: 50%;
                transform: translateX(-50%);
                z-index: 10;
                display: flex;
                flex-direction: column;
                align-items: center;
                opacity: 0;
                animation: fadeIn 1s 1.5s forwards ease-out;
            }
            
            .mouse {
                width: 30px;
                height: 50px;
                border: 2px solid rgba(255, 255, 255, 0.6);
                border-radius: 20px;
                position: relative;
                margin-bottom: 10px;
            }
            
            .wheel {
                width: 6px;
                height: 6px;
                background-color: white;
                border-radius: 50%;
                position: absolute;
                top: 10px;
                left: 50%;
                transform: translateX(-50%);
                animation: scroll 2s infinite;
            }
            
            @keyframes scroll {
                0% {
                    opacity: 1;
                    transform: translateX(-50%) translateY(0);
                }
                100% {
                    opacity: 0;
                    transform: translateX(-50%) translateY(20px);
                }
            }
            
            .scroll-arrow {
                display: block;
                width: 10px;
                height: 10px;
                border-right: 2px solid rgba(255, 255, 255, 0.6);
                border-bottom: 2px solid rgba(255, 255, 255, 0.6);
                transform: rotate(45deg);
                margin: -5px 0;
                animation: arrow 2s infinite;
            }
            
            .scroll-arrow:nth-child(2) {
                animation-delay: 0.2s;
            }
            
            .scroll-arrow:nth-child(3) {
                animation-delay: 0.4s;
            }
            
            @keyframes arrow {
                0% {
                    opacity: 0;
                    transform: rotate(45deg) translate(-20px, -20px);
                }
                50% {
                    opacity: 1;
                }
                100% {
                    opacity: 0;
                    transform: rotate(45deg) translate(20px, 20px);
                }
            }
            
            /* Feature Cards */
            .feature-card {
                position: relative;
                border-radius: var(--radius-lg);
                overflow: hidden;
                background-color: white;
                box-shadow: var(--shadow-md);
                height: 100%;
                transition: transform var(--transition-fast), box-shadow var(--transition-fast);
            }
            
            .feature-card:hover {
                transform: translateY(-10px);
                box-shadow: var(--shadow-lg);
            }
            
            .feature-card-media {
                position: relative;
                height: 240px;
                overflow: hidden;
            }
            
            .feature-card-img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform var(--transition-medium);
            }
            
            .feature-card:hover .feature-card-img {
                transform: scale(1.05);
            }
            
            .feature-card-overlay {
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: linear-gradient(to bottom, rgba(0,0,0,0) 50%, rgba(0,0,0,0.7) 100%);
            }
            
            .feature-card-icon {
                position: absolute;
                bottom: 5px;
                right: 25px;
                width: 60px;
                height: 60px;
                border-radius: var(--radius-full);
                background-color: var(--color-primary);
                color: white;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.5rem;
                box-shadow: var(--shadow-md);
                z-index: 10;
                transition: transform var(--transition-fast);
            }
            
            .feature-card:hover .feature-card-icon {
                transform: scale(1.1) rotate(10deg);
            }
            
            .feature-card-body {
                padding: 2rem;
                position: relative;
            }
            
            .feature-card-title {
                font-weight: 700;
                font-size: 1.5rem;
                margin-bottom: 1rem;
            }
            
            .feature-card-text {
                color: var(--color-gray);
                margin-bottom: 1.5rem;
                line-height: 1.6;
            }
            
            .feature-card-link {
                color: var(--color-primary);
                font-weight: 600;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                position: relative;
                transition: var(--transition-fast);
            }
            
            .feature-card-link::after {
                content: "";
                position: absolute;
                bottom: -2px;
                left: 0;
                width: 0;
                height: 2px;
                background-color: var(--color-primary);
                transition: width var(--transition-fast);
            }
            
            .feature-card-link:hover {
                color: var(--color-primary);
            }
            
            .feature-card-link:hover::after {
                width: 100%;
            }
            
            /* Featured Experience */
            .featured-experience {
                display: grid;
                grid-template-columns: 1fr 1fr;
                border-radius: var(--radius-lg);
                overflow: hidden;
                background: white;
                box-shadow: var(--shadow-lg);
                margin-bottom: 2rem;
            }
            
            .featured-experience-image {
                height: 100%;
                min-height: 400px;
                overflow: hidden;
                position: relative;
            }
            
            .featured-experience-image img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform var(--transition-medium);
            }
            
            .featured-experience:hover .featured-experience-image img {
                transform: scale(1.05);
            }
            
            .featured-experience-content {
                padding: 3rem;
                display: flex;
                flex-direction: column;
            }
            
            .featured-badge-container {
                display: flex;
                gap: 1rem;
                margin-bottom: 1.5rem;
            }
            
            .featured-badge {
                display: inline-block;
                padding: 0.35rem 1rem;
                background-color: var(--color-primary-light);
                color: var(--color-primary);
                font-weight: 600;
                font-size: 0.875rem;
                border-radius: var(--radius-full);
            }
            
            .limited-badge {
                display: inline-block;
                padding: 0.35rem 1rem;
                background-color: var(--color-accent-light);
                color: var(--color-accent);
                font-weight: 600;
                font-size: 0.875rem;
                border-radius: var(--radius-full);
            }
            
            .featured-title {
                font-size: 2rem;
                font-weight: 800;
                margin-bottom: 1rem;
                color: var(--color-dark);
            }
            
            .featured-description {
                color: var(--color-gray);
                margin-bottom: 2rem;
                line-height: 1.7;
            }
            
            .featured-highlights {
                display: flex;
                flex-wrap: wrap;
                gap: 1.5rem;
                margin-bottom: 2rem;
            }
            
            .featured-highlight {
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }
            
            .featured-highlight i {
                color: var(--color-primary);
                font-size: 1.25rem;
            }
            
            .featured-footer {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-top: auto;
                margin-bottom: 2rem;
            }
            
            .featured-rating {
                display: flex;
                flex-direction: column;
            }
            
            .stars {
                display: flex;
                gap: 2px;
                color: var(--color-accent);
                margin-bottom: 0.25rem;
            }
            
            .rating-text {
                font-size: 0.875rem;
                color: var(--color-gray);
            }
            
            .featured-price {
                text-align: right;
            }
            
            .price-label {
                display: block;
                color: var(--color-gray);
                font-size: 0.75rem;
                margin-bottom: -0.25rem;
            }
            
            .price-value {
                font-size: 2rem;
                font-weight: 800;
                color: var(--color-primary);
            }
            
            .featured-cta-button {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 1rem 2rem;
                background-color: var(--color-primary);
                color: white;
                font-weight: 600;
                border-radius: var(--radius-full);
                text-decoration: none;
                transition: all var(--transition-fast);
                box-shadow: var(--shadow-md);
                width: 100%;
            }
            
            .featured-cta-button:hover {
                background-color: var(--color-primary);
                color: white;
                box-shadow: var(--shadow-lg);
                transform: translateY(-2px);
            }
            
            /* Inspiration Cards */
            .inspiration-card {
                border-radius: var(--radius-md);
                overflow: hidden;
                background: white;
                box-shadow: var(--shadow-sm);
                height: 100%;
                transition: transform var(--transition-fast), box-shadow var(--transition-fast);
            }
            
            .inspiration-card:hover {
                transform: translateY(-5px);
                box-shadow: var(--shadow-md);
            }
            
            .inspiration-card-image {
                height: 200px;
                overflow: hidden;
            }
            
            .inspiration-card-image img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform var(--transition-medium);
            }
            
            .inspiration-card:hover .inspiration-card-image img {
                transform: scale(1.05);
            }
            
            .inspiration-card-content {
                padding: 1.5rem;
            }
            
            .inspiration-tag {
                display: inline-block;
                padding: 0.25rem 0.75rem;
                font-size: 0.75rem;
                font-weight: 600;
                border-radius: var(--radius-full);
                margin-bottom: 1rem;
            }
            
            .inspiration-tag.coastal {
                background-color: rgba(59, 130, 246, 0.1);
                color: var(--color-info);
            }
            
            .inspiration-tag.cultural {
                background-color: rgba(245, 158, 11, 0.1);
                color: var(--color-warning);
            }
            
            .inspiration-tag.nature {
                background-color: rgba(16, 185, 129, 0.1);
                color: var(--color-success);
            }
            
            .inspiration-title {
                font-weight: 700;
                font-size: 1.25rem;
                margin-bottom: 0.75rem;
            }
            
            .inspiration-text {
                color: var(--color-gray);
                font-size: 0.9375rem;
                margin-bottom: 1rem;
            }
            
            .inspiration-link {
                color: var(--color-primary);
                font-weight: 600;
                font-size: 0.9375rem;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                position: relative;
                transition: var(--transition-fast);
            }
            
            .inspiration-link::after {
                content: "→";
                margin-left: 0.5rem;
                transition: transform var(--transition-fast);
            }
            
            .inspiration-link:hover {
                color: var(--color-primary);
            }
            
            .inspiration-link:hover::after {
                transform: translateX(3px);
            }
            
            /* Stats Container */
            .stats-container {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 1.5rem;
            }
            
            .stat-card {
                display: flex;
                align-items: center;
                gap: 1.5rem;
                padding: 1.5rem;
                border-radius: var(--radius-md);
                background: white;
                box-shadow: var(--shadow-sm);
                transition: transform var(--transition-fast);
            }
            
            .stat-card:hover {
                transform: translateY(-5px);
            }
            
            .stat-card.destinations {
                border-left: 4px solid var(--color-success);
            }
            
            .stat-card.experiences {
                border-left: 4px solid var(--color-info);
            }
            
            .stat-card.trips {
                border-left: 4px solid var(--color-warning);
            }
            
            .stat-card.favorites {
                border-left: 4px solid var(--color-danger);
            }
            
            .stat-icon {
                width: 50px;
                height: 50px;
                border-radius: var(--radius-full);
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.25rem;
            }
            
            .destinations .stat-icon {
                background-color: rgba(16, 185, 129, 0.1);
                color: var(--color-success);
            }
            
            .experiences .stat-icon {
                background-color: rgba(59, 130, 246, 0.1);
                color: var(--color-info);
            }
            
            .trips .stat-icon {
                background-color: rgba(245, 158, 11, 0.1);
                color: var(--color-warning);
            }
            
            .favorites .stat-icon {
                background-color: rgba(239, 68, 68, 0.1);
                color: var(--color-danger);
            }
            
            .stat-content {
                flex: 1;
            }
            
            .stat-value {
                font-size: 2rem;
                font-weight: 800;
                margin: 0;
                line-height: 1;
            }
            
            .stat-label {
                color: var(--color-gray);
                font-size: 0.9375rem;
                margin: 0.25rem 0 0 0;
            }
            
            /* Activity Timeline */
            .activity-timeline {
                position: relative;
                padding-left: 2rem;
            }
            
            .activity-timeline::before {
                content: "";
                position: absolute;
                top: 0;
                bottom: 0;
                left: 8px;
                width: 2px;
                background-color: var(--color-gray-light);
            }
            
            .activity-item {
                position: relative;
                padding: 1.5rem 0;
                display: flex;
                align-items: center;
                gap: 1.5rem;
            }
            
            .activity-item:not(:last-child) {
                border-bottom: 1px solid var(--color-gray-light);
            }
            
            .activity-icon {
                width: 30px;
                height: 30px;
                border-radius: var(--radius-full);
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1rem;
                position: absolute;
                left: -37px;
                z-index: 5;
                box-shadow: 0 0 0 4px white, var(--shadow-sm);
            }
            
            .activity-icon.booking {
                background-color: var(--color-success);
                color: white;
            }
            
            .activity-icon.favorite {
                background-color: var(--color-info);
                color: white;
            }
            
            .activity-icon.visit {
                background-color: var(--color-warning);
                color: white;
            }
            
            .activity-icon.review {
                background-color: var(--color-primary);
                color: white;
            }
            
            .activity-content {
                flex: 1;
            }
            
            .activity-title {
                font-weight: 600;
                margin-bottom: 0.25rem;
                font-size: 1.05rem;
            }
            
            .activity-title span {
                font-weight: 700;
                color: var(--color-primary);
            }
            
            .activity-time {
                color: var(--color-gray);
                font-size: 0.875rem;
                margin: 0;
            }
            
            /* Footer */
            .site-footer {
                padding-top: 4rem;
                margin-top: 2rem;
                border-top: 1px solid var(--color-gray-light);
            }
            
            .footer-main {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                margin-bottom: 2rem;
                flex-wrap: wrap;
                gap: 2rem;
            }
            
            .footer-brand {
                max-width: 300px;
            }
            
            .footer-logo {
                width: 50px;
                height: 50px;
                background-color: var(--color-primary);
                color: white;
                border-radius: var(--radius-md);
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.5rem;
                margin-bottom: 1rem;
            }
            
            .footer-title {
                font-weight: 700;
                margin-bottom: 0.5rem;
            }
            
            .footer-tagline {
                color: var(--color-gray);
                margin-bottom: 1.5rem;
            }
            
            .footer-social {
                display: flex;
                gap: 1rem;
            }
            
            .social-link {
                width: 36px;
                height: 36px;
                border-radius: var(--radius-full);
                background-color: var(--color-gray-light);
                color: var(--color-dark);
                display: flex;
                align-items: center;
                justify-content: center;
                transition: all var(--transition-fast);
            }
            
            .social-link:hover {
                background-color: var(--color-primary);
                color: white;
                transform: translateY(-3px);
            }
            
            .footer-links ul {
                list-style: none;
                padding: 0;
                margin: 0;
                display: flex;
                gap: 1.5rem;
            }
            
            .footer-links a {
                color: var(--color-dark);
                text-decoration: none;
                transition: color var(--transition-fast);
            }
            
            .footer-links a:hover {
                color: var(--color-primary);
                text-decoration: none;
            }
            
            .footer-copyright {
                padding-top: 2rem;
                border-top: 1px solid var(--color-gray-light);
                display: flex;
                justify-content: space-between;
                align-items: center;
                flex-wrap: wrap;
                gap: 1rem;
                margin-bottom: 1rem;
            }
            
            .footer-copyright p {
                margin: 0;
                color: var(--color-gray);
                font-size: 0.875rem;
            }
            
            .user-info {
                color: var(--color-primary);
                font-weight: 500;
            }
            
            /* Animation Keyframes */
            @keyframes fadeIn {
                from {
                    opacity: 0;
                }
                to {
                    opacity: 1;
                }
            }
            
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            /* Media Queries */
            @media (max-width: 992px) {
                .hero-title {
                    font-size: 3.5rem;
                }
                
                .featured-experience {
                    grid-template-columns: 1fr;
                }
                
                .featured-experience-image {
                    min-height: 300px;
                }
                
                .featured-experience-content {
                    padding: 2rem;
                }
            }
            
            @media (max-width: 768px) {
                .hero-title {
                    font-size: 3rem;
                }
                
                .hero-subtitle {
                    font-size: 1.1rem;
                }
                
                .section-title {
                    font-size: 2rem;
                }
                
                .footer-main {
                    flex-direction: column;
                    gap: 2rem;
                }
                
                .footer-links ul {
                    flex-direction: column;
                    gap: 1rem;
                }
                
                .footer-copyright {
                    flex-direction: column;
                    text-align: center;
                }
            }
            
            @media (max-width: 576px) {
                .hero-buttons {
                    flex-direction: column;
                    width: 100%;
                }
                
                .btn-hero {
                    width: 100%;
                }
                
                .stats-container {
                    grid-template-columns: 1fr;
                }
            }
        </style>
    </x-slot>
</x-app-layout>