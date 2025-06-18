<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cambodia Travel - Kingdom of Wonder</title>
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --gold: #D4AF37;
            --gold-light: #F8E9A1;
            --teal: #24A39D;
            --teal-light: #A4DBD8;
            --red: #9E2A2B;
            --navy: #1C2541;
            --dark: #0B132B;
            --light: #F5F5F5;
            --white: #FFFFFF;
            --gray: #7D8597;
            --shadow-sm: 0 2px 4px rgba(0, 0, 0, 0.05);
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 15px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Roboto', sans-serif;
            color: var(--dark);
            background-color: var(--light);
        }
        
        .container {
            max-width: 1440px;
            margin: 0 auto;
            padding: 0 2rem;
        }
        
        /* Header */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            padding: 1.5rem 0;
            z-index: 100;
            transition: var(--transition);
        }
        
        .header-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo-container {
            display: flex;
            align-items: center;
        }
        
        .logo {
            height: 40px;
            margin-right: 0.75rem;
        }
        
        .logo-text {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--white);
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .auth-controls {
            display: flex;
            gap: 1rem;
        }
        
        .auth-btn {
            padding: 0.75rem 1.5rem;
            border-radius: 30px;
            font-weight: 500;
            text-decoration: none;
            transition: var(--transition);
            border: none;
            font-size: 0.9rem;
            cursor: pointer;
            display: flex;
            align-items: center;
        }
        
        .auth-btn i {
            margin-right: 0.5rem;
            font-size: 1rem;
        }
        
        .signin-btn {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(8px);
            color: var(--white);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .signin-btn:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-2px);
        }
        
        .register-btn {
            background-color: var(--gold);
            color: var(--dark);
            box-shadow: 0 4px 12px rgba(212, 175, 55, 0.3);
        }
        
        .register-btn:hover {
            background-color: #E5C158;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(212, 175, 55, 0.4);
        }
        
        /* Hero Section */
        .hero {
            height: 100vh;
            position: relative;
            background-color: var(--dark);
            overflow: hidden;
        }
        
        .hero-slider {
            height: 100%;
            position: relative;
        }
        
        .slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 1s ease;
            background-size: cover;
            background-position: center;
        }
        
        .slide.active {
            opacity: 1;
        }
        
        .slide::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to right, rgba(11, 19, 43, 0.8), rgba(11, 19, 43, 0.4));
        }
        
        .hero-content {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 10;
            display: flex;
        }
        
        .hero-text {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding-left: 8%;
            padding-right: 2%;
        }
        
        .hero-cards {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        
        .country-tag {
            display: inline-block;
            padding: 0.5rem 1.5rem;
            background-color: rgba(255, 255, 255, 0.1);
            color: var(--gold-light);
            border-radius: 30px;
            font-size: 0.9rem;
            font-weight: 500;
            backdrop-filter: blur(4px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 1rem;
            animation: fadeInUp 0.8s ease 0.3s forwards;
            opacity: 0;
            transform: translateY(20px);
        }
        
        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: 6rem;
            font-weight: 800;
            color: var(--white);
            line-height: 1;
            margin-bottom: 1.5rem;
            animation: fadeInUp 0.8s ease 0.5s forwards;
            opacity: 0;
            transform: translateY(20px);
        }
        
        .hero-title span {
            color: var(--gold);
        }
        
        .hero-subtitle {
            font-size: 1.2rem;
            color: var(--white);
            margin-bottom: 2rem;
            max-width: 600px;
            line-height: 1.6;
            animation: fadeInUp 0.8s ease 0.7s forwards;
            opacity: 0;
            transform: translateY(20px);
        }
        
        .hero-cta {
            animation: fadeInUp 0.8s ease 0.9s forwards;
            opacity: 0;
            transform: translateY(20px);
        }
        
        .cta-btn {
            display: inline-flex;
            align-items: center;
            background: var(--teal);
            color: var(--white);
            padding: 1rem 2rem;
            border-radius: 30px;
            font-weight: 500;
            text-decoration: none;
            transition: var(--transition);
            font-size: 1rem;
            box-shadow: 0 4px 12px rgba(36, 163, 157, 0.3);
        }
        
        .cta-btn:hover {
            background: #2BB8B1;
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(36, 163, 157, 0.4);
        }
        
        .cta-btn i {
            margin-left: 0.75rem;
            transition: var(--transition);
        }
        
        .cta-btn:hover i {
            transform: translateX(4px);
        }
        
        /* Destination Cards */
        .destination-container {
            position: relative;
            width: 100%;
            height: 100%;
        }
        
        .destination-grid {
            position: absolute;
            top: 50%;
            right: 10%;
            transform: translateY(-50%);
            width: 450px;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-template-rows: repeat(3, 1fr);
            grid-gap: 15px;
            animation: fadeIn 1s ease 1.2s forwards;
            opacity: 0;
        }
        
        .destination-card {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            transition: var(--transition);
            box-shadow: var(--shadow);
            cursor: pointer;
        }
        
        .destination-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }
        
        .destination-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .destination-card:hover img {
            transform: scale(1.05);
        }
        
        .card-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.7), transparent);
            padding: 1rem;
            color: var(--white);
        }
        
        .card-title {
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 0.25rem;
        }
        
        .card-rating {
            display: flex;
            align-items: center;
            font-size: 0.75rem;
        }
        
        .stars {
            color: var(--gold);
            margin-right: 0.25rem;
        }
        
        /* Card Positions */
        .destination-card:nth-child(1) {
            grid-column: 1 / 3;
            grid-row: 1 / 3;
            height: 100%;
            z-index: 3;
        }
        
        .destination-card:nth-child(2) {
            grid-column: 3 / 5;
            grid-row: 1 / 2;
            z-index: 2;
        }
        
        .destination-card:nth-child(3) {
            grid-column: 3 / 5;
            grid-row: 2 / 4;
            z-index: 2;
        }
        
        .destination-card:nth-child(4) {
            grid-column: 1 / 3;
            grid-row: 3 / 4;
            z-index: 1;
        }
        
        
        /* Slide Controls */
        .slide-controls {
            position: absolute;
            bottom: 3rem;
            left: 8%;
            display: flex;
            align-items: center;
            z-index: 20;
            animation: fadeIn 1s ease 1.4s forwards;
            opacity: 0;
        }
        
        .slide-dots {
            display: flex;
            gap: 0.75rem;
        }
        
        .slide-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            cursor: pointer;
            transition: var(--transition);
        }
        
        .slide-dot.active {
            background: var(--white);
            transform: scale(1.2);
        }
        
        .slide-dot:hover {
            background: rgba(255, 255, 255, 0.8);
        }
        
        .slide-arrows {
            display: flex;
            margin-left: 2rem;
            gap: 0.75rem;
        }
        
        .slide-arrow {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--white);
            transition: var(--transition);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .slide-arrow:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }
        
        /* Animations */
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
        @media (max-width: 1280px) {
            .hero-title {
                font-size: 5rem;
            }
            
            .destination-grid {
                width: 400px;
                right: 5%;
            }
        }
        
        @media (max-width: 1024px) {
            .hero-content {
                flex-direction: column;
                padding: 0 2rem;
            }
            
            .hero-text {
                padding: 0;
                align-items: center;
                text-align: center;
                padding-top: 7rem;
                height: 50%;
            }
            
            .hero-title {
                font-size: 4rem;
            }
            
            .hero-subtitle {
                margin: 0 auto 2rem;
            }
            
            .hero-cards {
                height: 50%;
                align-items: flex-start;
            }
            
            .destination-grid {
                position: relative;
                top: 0;
                right: 0;
                transform: none;
                max-width: 600px;
                margin: 0 auto;
            }
            
            .slide-controls {
                left: 50%;
                transform: translateX(-50%);
                justify-content: center;
            }
        }
        
        @media (max-width: 768px) {
            .hero-title {
                font-size: 3.5rem;
            }
            
            .hero-subtitle {
                font-size: 1rem;
            }
            
            .destination-grid {
                max-width: 450px;
                grid-gap: 10px;
            }
            
            .card-title {
                font-size: 0.8rem;
            }
        }
        
        @media (max-width: 576px) {
            .header {
                padding: 1rem 0;
            }
            
            .auth-btn {
                padding: 0.5rem 1rem;
                font-size: 0.8rem;
            }
            
            .logo-text {
                font-size: 1.2rem;
            }
            
            .logo {
                height: 30px;
            }
            
            .hero-text {
                padding-top: 5rem;
            }
            
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 0.9rem;
            }
            
            .country-tag {
                font-size: 0.8rem;
                padding: 0.4rem 1rem;
            }
            
            .cta-btn {
                padding: 0.75rem 1.5rem;
                font-size: 0.9rem;
            }
            
            .destination-grid {
                display: flex;
                flex-direction: column;
                max-width: 280px;
                gap: 10px;
            }
            
            .destination-card {
                height: 120px !important;
            }
            
            .slide-controls {
                bottom: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-inner">
                <div class="logo-container">
                    <div class="logo-text">Cambodia Travel</div>
                </div>
                
                <div class="auth-controls">
                    @auth
                        @if(Auth::user()->is_admin)
                            <a href="{{ route('admin.dashboard') }}" class="auth-btn signin-btn">
                                <i class="fas fa-user-shield"></i> Admin Dashboard
                            </a>
                        @else
                            <a href="{{ route('home') }}" class="auth-btn signin-btn">
                                <i class="fas fa-home"></i> Go to Homepage
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="auth-btn signin-btn">
                            <i class="fas fa-sign-in-alt"></i> Sign in
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="auth-btn register-btn">
                                <i class="fas fa-user-plus"></i> Get started
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <main class="hero">
        <div class="hero-slider">
            <div class="slide active" style="background-image: url('/storage/attractions/angkor-wat.jpg')"></div>
            <div class="slide" style="background-image: url('/storage/attractions/bayon-temple.jpg')"></div>
            <div class="slide" style="background-image: url('/storage/attractions/royal-palace.jpg')"></div>
            <div class="slide" style="background-image: url('/storage/attractions/kachang.jpg')"></div>
        </div>
        
        <div class="hero-content">
            <div class="hero-text">
                <div class="country-tag">KINGDOM OF WONDER</div>
                <h1 class="hero-title">Discover <span>Cambodia</span></h1>
                <p class="hero-subtitle">
                    Journey through ancient temples, pristine beaches, and vibrant culture. 
                    Experience the authentic warmth of Khmer hospitality.
                </p>
                <div class="hero-cta">
                    <a href="{{ auth()->check() ? (Auth::user()->is_admin ? route('admin.dashboard') : route('home')) : route('login') }}" class="cta-btn">
                        Begin Your Journey <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            
            <div class="hero-cards">
                <div class="destination-container">
                    <div class="destination-grid">
                        <!-- Main Attraction - Angkor Wat -->
                        <div class="destination-card" onclick="changeRandomSlide()">
                            <img src="/storage/attractions/angkor-wat.jpg" alt="Angkor Wat">
                            <div class="card-overlay">
                                <h3 class="card-title">Angkor Wat</h3>
                                <div class="card-rating">
                                    <div class="stars">★★★★★</div>
                                    <span>4.9</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Royal Palace -->
                        <div class="destination-card" onclick="changeRandomSlide()">
                            <img src="/storage/attractions/royal-palace.jpg" alt="Royal Palace">
                            <div class="card-overlay">
                                <h3 class="card-title">Royal Palace</h3>
                                <div class="card-rating">
                                    <div class="stars">★★★★★</div>
                                    <span>4.7</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Beaches -->
                        <div class="destination-card" onclick="changeRandomSlide()">
                            <img src="/storage/attractions/bayon-temple.jpg" alt="Koh Rong Islands">
                            <div class="card-overlay">
                                <h3 class="card-title">Bayon Temple</h3>
                                <div class="card-rating">
                                    <div class="stars">★★★★★</div>
                                    <span>4.8</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Floating Village -->
                        <div class="destination-card" onclick="changeRandomSlide()">
                            <img src="/storage/attractions/kachang.jpg" alt="Tonle Sap">
                            <div class="card-overlay">
                                <h3 class="card-title">Kachang</h3>
                                <div class="card-rating">
                                    <div class="stars">★★★★★</div>
                                    <span>4.6</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="slide-controls">
            <div class="slide-dots">
                <div class="slide-dot active" data-slide="0"></div>
                <div class="slide-dot" data-slide="1"></div>
                <div class="slide-dot" data-slide="2"></div>
                <div class="slide-dot" data-slide="3"></div>
            </div>
            <div class="slide-arrows">
                <div class="slide-arrow prev">
                    <i class="fas fa-chevron-left"></i>
                </div>
                <div class="slide-arrow next">
                    <i class="fas fa-chevron-right"></i>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Define array of background image paths
        const backgroundImages = [
            '/storage/attractions/angkor-wat.jpg',
            '/storage/attractions/phnom-penh-palace.jpg',
            '/storage/attractions/sihanoukville.jpg',
            '/storage/attractions/tonle-sap.jpg',
            '/storage/attractions/bayon-temple.jpg',
            '/storage/attractions/silver-pagoda.jpg',
            '/storage/attractions/bamboo-island.jpg',
            '/storage/attractions/kampot.jpg'
        ];
        
        // Slideshow functionality
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.slide');
            const dots = document.querySelectorAll('.slide-dot');
            const prevArrow = document.querySelector('.slide-arrow.prev');
            const nextArrow = document.querySelector('.slide-arrow.next');
            let currentSlide = 0;
            const slideCount = slides.length;
            
            // Function to change slide
            window.goToSlide = function(index) {
                // Handle index overflow
                if (index < 0) index = slideCount - 1;
                if (index >= slideCount) index = 0;
                
                // Remove active class from all slides and dots
                slides.forEach(slide => slide.classList.remove('active'));
                dots.forEach(dot => dot.classList.remove('active'));
                
                // Add active class to current slide and dot
                slides[index].classList.add('active');
                dots[index].classList.add('active');
                
                // Update current slide index
                currentSlide = index;
            }
            
            // Random slide function
            window.changeRandomSlide = function() {
                const randomIndex = Math.floor(Math.random() * slideCount);
                goToSlide(randomIndex);
                
                // Also change the background image to a random one
                const randomBgIndex = Math.floor(Math.random() * backgroundImages.length);
                const activeSlide = document.querySelector('.slide.active');
                activeSlide.style.backgroundImage = `url('${backgroundImages[randomBgIndex]}')`;
            }
            
            // Click event for dots
            dots.forEach(dot => {
                dot.addEventListener('click', function() {
                    const slideIndex = parseInt(this.getAttribute('data-slide'));
                    goToSlide(slideIndex);
                });
            });
            
            // Click events for arrows
            prevArrow.addEventListener('click', function() {
                goToSlide(currentSlide - 1);
            });
            
            nextArrow.addEventListener('click', function() {
                goToSlide(currentSlide + 1);
            });
            
            // Auto-slide every 5 seconds
            setInterval(function() {
                goToSlide(currentSlide + 1);
            }, 5000);
            
            // Initialize with first slide
            goToSlide(0);
        });
    </script>
</body>
</html>