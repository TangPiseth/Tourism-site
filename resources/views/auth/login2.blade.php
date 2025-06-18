<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cambodia Travel Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2a9d8f;
            --secondary: #264653;
            --accent: #e9c46a;
            --light: #f8f9fa;
            --dark: #212529;
            --gradient-gold: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
            --gradient-primary: linear-gradient(135deg, #2a9d8f 0%, #1e73f3 100%);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            min-height: 100vh;
            color: #333;
        }

        /* Navigation */
        .navbar {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .bg-primary-gradient {
            background: var(--gradient-primary);
        }
        
        .nav-link {
            transition: all 0.3s ease;
            border-radius: 8px;
            padding: 8px 15px !important;
        }
        
        .nav-link:hover {
            background: rgba(255,255,255,0.15);
            transform: translateY(-1px);
        }
        
        .nav-link.active {
            background: rgba(255,255,255,0.25) !important;
            transform: translateY(-1px);
        }
        
        .navbar-brand img {
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        /* Auth Pages */
        .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: linear-gradient(rgba(38, 70, 83, 0.9), rgba(38, 70, 83, 0.8)), 
                        url('https://images.unsplash.com/photo-1503220317375-aaad61436b1b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
        }

        .auth-card {
            backdrop-filter: blur(10px);
            background-color: rgba(33, 37, 41, 0.85) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            border-radius: 15px;
            color: white;
        }

        .auth-form .form-control {
            background-color: rgba(255, 255, 255, 0.05) !important;
            border: 1px solid rgba(255, 255, 255, 0.2) !important;
            color: white !important;
            transition: all 0.3s ease;
            border-radius: 0.5rem;
            padding: 12px 15px;
        }

        .auth-form .form-control:focus {
            background: rgba(255, 255, 255, 0.1) !important;
            border-color: var(--primary) !important;
            box-shadow: 0 0 0 0.25rem rgba(42, 157, 143, 0.25);
        }
        
        .auth-form .input-group-text {
            background-color: rgba(255, 255, 255, 0.05) !important;
            border: 1px solid rgba(255, 255, 255, 0.2) !important;
            color: white !important;
        }
        
        .btn-auth {
            background: var(--gradient-primary);
            border: none;
            padding: 12px 20px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }
        
        .btn-auth:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }
        
        .btn-auth-outline {
            background: transparent;
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
        }
        
        .btn-auth-outline:hover {
            background: rgba(255, 255, 255, 0.1);
        }
        
        .form-check-input:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }
        
        .auth-link {
            color: var(--accent);
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .auth-link:hover {
            color: white;
            text-decoration: underline;
        }
        
        .auth-icon {
            font-size: 2.5rem;
            margin-bottom: 20px;
            color: var(--accent);
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .auth-divider {
            position: relative;
            margin: 30px 0;
            text-align: center;
        }
        
        .auth-divider::before {
            content: "";
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: rgba(255, 255, 255, 0.2);
        }
        
        .auth-divider span {
            position: relative;
            padding: 0 15px;
            background: rgba(33, 37, 41, 0.85);
            z-index: 1;
        }
        
        .social-login .btn {
            border-radius: 50px;
            padding: 10px 20px;
            font-weight: 500;
        }
        
        .social-login .btn i {
            margin-right: 8px;
        }
        
        .feature-card {
            border-radius: 15px;
            overflow: hidden;
            height: 100%;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            transition: all 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        }
        
        .feature-card img {
            height: 180px;
            object-fit: cover;
        }
        
        .feature-card .card-body {
            padding: 25px;
        }
        
        .feature-card .icon {
            font-size: 2rem;
            margin-bottom: 15px;
            color: var(--primary);
        }
        
        .auth-footer {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0, 0, 0, 0.3);
            padding: 15px 0;
            text-align: center;
            color: rgba(255, 255, 255, 0.7);
        }
        
        .auth-footer a {
            color: var(--accent);
            text-decoration: none;
            margin: 0 10px;
        }
        
        .auth-footer a:hover {
            color: white;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary-gradient shadow-lg py-3 sticky-top" style="z-index: 1030;">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <span class="ms-2 fw-bold fs-4">Cambodia Travel</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item mx-2">
                        <a class="nav-link d-flex align-items-center" href="#">
                            <i class="fas fa-map-marked-alt me-2"></i>
                            <span class="fw-medium">Provinces</span>
                        </a>
                    </li>
                    <li class="nav-item mx-2">
                        <a class="nav-link d-flex align-items-center" href="#">
                            <i class="fas fa-bed me-2"></i>
                            <span class="fw-medium">Stays</span>
                        </a>
                    </li>
                    <li class="nav-item mx-2">
                        <a class="nav-link d-flex align-items-center" href="#">
                            <i class="fas fa-camera-retro me-2"></i>
                            <span class="fw-medium">Attractions</span>
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-4">
                    <ul class="navbar-nav">
                        <li class="nav-item mx-2">
                            <a class="nav-link d-flex align-items-center" href="#">
                                <i class="fas fa-info-circle me-2"></i>
                                <span class="fw-medium">About</span>
                            </a>
                        </li>
                        <li class="nav-item mx-2">
                            <a class="nav-link d-flex align-items-center" href="#">
                                <i class="fas fa-address-book me-2"></i>
                                <span class="fw-medium">Contact</span>
                            </a>
                        </li>
                    </ul>

                    <div class="border-start ps-4 ms-2">
                        <div class="d-flex gap-2">
                            <a href="#login-section" class="btn btn-outline-light btn-sm">
                                <i class="fas fa-sign-in-alt me-2"></i>
                                Login
                            </a>
                            <a href="#register-section" class="btn btn-outline-light btn-sm">
                                <i class="fas fa-user-plus me-2"></i>
                                Register
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Login Section -->
    <section id="login-section" class="auth-container">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="row g-5">
                        <div class="col-md-6 d-flex align-items-center">
                            <div>
                                <h1 class="display-4 fw-bold text-white mb-4">Welcome Back Traveler!</h1>
                                <p class="text-white-50 mb-5">Sign in to access your travel plans, saved destinations, and exclusive deals.</p>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <div class="feature-card">
                                            <div class="card-body">
                                                <div class="icon text-primary">
                                                    <i class="fas fa-map-marked-alt"></i>
                                                </div>
                                                <h5 class="fw-bold">Personalized Itineraries</h5>
                                                <p class="text-muted">Access your saved travel plans and create new adventures.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <div class="feature-card">
                                            <div class="card-body">
                                                <div class="icon text-primary">
                                                    <i class="fas fa-percent"></i>
                                                </div>
                                                <h5 class="fw-bold">Exclusive Deals</h5>
                                                <p class="text-muted">Get special discounts on accommodations and experiences.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="auth-card shadow-lg">
                                <div class="card-body p-4 p-md-5">
                                    <div class="text-center mb-4">
                                        <div class="auth-icon">
                                            <i class="fas fa-compass"></i>
                                        </div>
                                        <h2 class="fw-bold">Sign In</h2>
                                        <p class="text-white-50">Enter your credentials to continue your journey</p>
                                    </div>

                                    <form class="auth-form">
                                        <div class="mb-4">
                                            <label for="login-email" class="form-label">Email</label>
                                            <div class="input-group">
                                                <span class="input-group-text">
                                                    <i class="fas fa-envelope"></i>
                                                </span>
                                                <input id="login-email" type="email" class="form-control" placeholder="youremail@example.com">
                                            </div>
                                        </div>

                                        <div class="mb-4">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <label for="login-password" class="form-label">Password</label>
                                                <a href="#" class="auth-link small">Forgot Password?</a>
                                            </div>
                                            <div class="input-group">
                                                <span class="input-group-text">
                                                    <i class="fas fa-lock"></i>
                                                </span>
                                                <input id="login-password" type="password" class="form-control" placeholder="••••••••">
                                            </div>
                                        </div>

                                        <div class="mb-4 form-check">
                                            <input id="remember_me" type="checkbox" class="form-check-input">
                                            <label class="form-check-label" for="remember_me">Remember me</label>
                                        </div>

                                        <div class="d-grid mb-4">
                                            <button type="submit" class="btn btn-auth btn-lg">
                                                <i class="fas fa-sign-in-alt me-2"></i>Sign In and Explore
                                            </button>
                                        </div>

                                        <div class="auth-divider">
                                            <span>Or continue with</span>
                                        </div>

                                        <div class="social-login text-center mb-4">
                                            <button class="btn btn-light me-2">
                                                <i class="fab fa-google text-danger"></i> Google
                                            </button>
                                            <button class="btn btn-light">
                                                <i class="fab fa-facebook text-primary"></i> Facebook
                                            </button>
                                        </div>

                                        <div class="text-center">
                                            <p class="mb-0 text-white-50">
                                                New to Cambodia Travel?
                                                <a href="#register-section" class="auth-link fw-bold">Create an account</a>
                                            </p>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Register Section -->
    <section id="register-section" class="auth-container d-none">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="row g-5">
                        <div class="col-md-6 d-flex align-items-center">
                            <div>
                                <h1 class="display-4 fw-bold text-white mb-4">Start Your Journey</h1>
                                <p class="text-white-50 mb-5">Create an account to unlock personalized travel experiences and exclusive benefits.</p>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <div class="feature-card">
                                            <div class="card-body">
                                                <div class="icon text-primary">
                                                    <i class="fas fa-route"></i>
                                                </div>
                                                <h5 class="fw-bold">Plan Your Trip</h5>
                                                <p class="text-muted">Create and save your dream itineraries.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <div class="feature-card">
                                            <div class="card-body">
                                                <div class="icon text-primary">
                                                    <i class="fas fa-heart"></i>
                                                </div>
                                                <h5 class="fw-bold">Save Favorites</h5>
                                                <p class="text-muted">Bookmark destinations and experiences.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="auth-card shadow-lg">
                                <div class="card-body p-4 p-md-5">
                                    <div class="text-center mb-4">
                                        <div class="auth-icon">
                                            <i class="fas fa-map-signs"></i>
                                        </div>
                                        <h2 class="fw-bold">Create Account</h2>
                                        <p class="text-white-50">Join our travel community today</p>
                                    </div>

                                    <form class="auth-form">
                                        <div class="row">
                                            <div class="col-md-6 mb-4">
                                                <label for="first-name" class="form-label">First Name</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">
                                                        <i class="fas fa-user"></i>
                                                    </span>
                                                    <input id="first-name" type="text" class="form-control" placeholder="John">
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-4">
                                                <label for="last-name" class="form-label">Last Name</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">
                                                        <i class="fas fa-user"></i>
                                                    </span>
                                                    <input id="last-name" type="text" class="form-control" placeholder="Doe">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-4">
                                            <label for="register-email" class="form-label">Email</label>
                                            <div class="input-group">
                                                <span class="input-group-text">
                                                    <i class="fas fa-envelope"></i>
                                                </span>
                                                <input id="register-email" type="email" class="form-control" placeholder="you@example.com">
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-4">
                                                <label for="register-password" class="form-label">Password</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">
                                                        <i class="fas fa-lock"></i>
                                                    </span>
                                                    <input id="register-password" type="password" class="form-control" placeholder="••••••••">
                                                </div>
                                                <small class="text-white-50">Must be at least 8 characters</small>
                                            </div>
                                            <div class="col-md-6 mb-4">
                                                <label for="confirm-password" class="form-label">Confirm Password</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">
                                                        <i class="fas fa-lock"></i>
                                                    </span>
                                                    <input id="confirm-password" type="password" class="form-control" placeholder="••••••••">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-4 form-check">
                                            <input type="checkbox" id="terms" class="form-check-input">
                                            <label class="form-check-label" for="terms">
                                                I agree to receive travel updates and offers
                                            </label>
                                        </div>

                                        <div class="d-grid mb-4">
                                            <button type="submit" class="btn btn-auth btn-lg">
                                                <i class="fas fa-user-plus me-2"></i>Create Account
                                            </button>
                                        </div>

                                        <div class="auth-divider">
                                            <span>Already have an account?</span>
                                        </div>

                                        <div class="d-grid">
                                            <button type="button" class="btn btn-auth-outline btn-lg toggle-auth">
                                                <i class="fas fa-sign-in-alt me-2"></i>Sign In
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle between login and register sections
        document.querySelectorAll('.toggle-auth').forEach(button => {
            button.addEventListener('click', function() {
                document.getElementById('login-section').classList.toggle('d-none');
                document.getElementById('register-section').classList.toggle('d-none');
            });
        });
        
        // Navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                
                if(targetId === '#login-section' || targetId === '#register-section') {
                    document.getElementById('login-section').classList.add('d-none');
                    document.getElementById('register-section').classList.remove('d-none');
                    
                    if(targetId === '#login-section') {
                        document.getElementById('login-section').classList.remove('d-none');
                        document.getElementById('register-section').classList.add('d-none');
                    }
                    
                    // Scroll to the section
                    document.querySelector(targetId).scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>
</html>