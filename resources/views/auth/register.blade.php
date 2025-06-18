<x-guest-layout>
    <style>
        :root {
            --primary: #0ea5e9;
            --secondary: #0f172a;
            --accent: #f97316;
            --light: #f8fafc;
            --dark: #1e293b;
            --success: #10b981;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        
        .register-container {
            min-height: 100vh;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.97), rgba(15, 23, 42, 0.9)),
                url('https://images.unsplash.com/photo-1606577924006-27d39b132ae2?auto=format&fit=crop&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        .brand-logo {
            width: 80px;
            height: 80px;
            background-color: var(--accent);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            box-shadow: 0 10px 15px -3px rgba(249, 115, 22, 0.2);
            transform: rotate(-5deg);
            transition: transform 0.3s ease;
        }
        
        .brand-logo:hover {
            transform: rotate(0deg) scale(1.05);
        }

        .card {
            border-radius: 24px;
            overflow: hidden;
            backdrop-filter: blur(16px);
            background: rgba(30, 41, 59, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.6);
        }

        .input-wrapper {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .form-control {
            background-color: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: var(--light);
            border-radius: 12px;
            padding: 0.8rem 1rem 0.8rem 3rem;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.2);
            outline: none;
        }
        
        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }
        
        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.5);
            transition: color 0.3s ease;
        }
        
        .form-control:focus + .input-icon {
            color: var(--primary);
        }
        
        .form-label {
            color: rgba(255, 255, 255, 0.8);
            font-weight: 500;
            margin-bottom: 0.5rem;
            display: block;
        }

        .btn-primary {
            background-color: var(--primary);
            border: none;
            border-radius: 12px;
            padding: 0.8rem 1.5rem;
            font-weight: 600;
            letter-spacing: 0.025em;
            box-shadow: 0 10px 15px -3px rgba(14, 165, 233, 0.3);
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background-color: rgba(14, 165, 233, 0.9);
            transform: translateY(-2px);
            box-shadow: 0 15px 20px -3px rgba(14, 165, 233, 0.4);
        }
        
        .btn-primary:active {
            transform: translateY(0);
        }
        
        .remember-me {
            display: flex;
            align-items: center;
        }
        
        .form-check-input {
            background-color: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            width: 1.2rem;
            height: 1.2rem;
            margin-right: 0.5rem;
        }
        
        .form-check-input:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }
        
        .form-check-label {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
        }
        
        a {
            color: var(--primary);
            text-decoration: none;
            transition: all 0.2s ease;
            font-weight: 500;
        }
        
        a:hover {
            color: rgba(255, 255, 255, 0.9);
            text-decoration: underline;
        }
        
        .text-danger {
            color: #ef4444;
            font-size: 0.8rem;
            margin-top: 0.25rem;
        }
        
        .help-text {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.8rem;
            margin-top: 0.375rem;
        }
        
        .card-divider {
            height: 1px;
            background: linear-gradient(to right, transparent, rgba(255, 255, 255, 0.1), transparent);
            margin: 1.5rem 0;
        }
        
        @media (max-width: 768px) {
            .card {
                border-radius: 18px;
            }
            
            .brand-logo {
                width: 60px;
                height: 60px;
            }
        }
    </style>

    <div class="register-container d-flex align-items-center justify-content-center px-3">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-5">
                    <div class="text-center mb-4">
                        <div class="brand-logo mx-auto">
                            <i class="fas fa-compass fa-2x text-white"></i>
                        </div>
                        <h1 class="text-white fw-bold mb-1">Cambodia Travel</h1>
                        <p class="text-white-50 mb-0">Discover adventures, create memories</p>
                    </div>
                    
                    <div class="card border-0 text-white">
                        <div class="card-body p-4 p-lg-5">
                            <h2 class="fw-bold mb-1">Create Account</h2>
                            <p class="text-white-50 mb-4">Join our community of travelers</p>

                            <form method="POST" action="{{ route('register') }}">
                                @csrf

                                <!-- Name -->
                                <div class="mb-3">
                                    <label for="name" class="form-label">Full Name</label>
                                    <div class="input-wrapper">
                                        <input id="name" type="text" name="name" 
                                            class="form-control" 
                                            placeholder="Your full name"
                                            value="{{ old('name') }}" required autofocus>
                                        <i class="fas fa-user input-icon"></i>
                                    </div>
                                    <x-input-error :messages="$errors->get('name')" class="text-danger" />
                                </div>

                                <!-- Email -->
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address</label>
                                    <div class="input-wrapper">
                                        <input id="email" type="email" name="email"
                                            class="form-control"
                                            placeholder="you@example.com"
                                            value="{{ old('email') }}" required>
                                        <i class="fas fa-envelope input-icon"></i>
                                    </div>
                                    <x-input-error :messages="$errors->get('email')" class="text-danger" />
                                </div>

                                <!-- Password -->
                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <div class="input-wrapper">
                                        <input id="password" type="password" name="password"
                                            class="form-control"
                                            placeholder="••••••••" required>
                                        <i class="fas fa-lock input-icon"></i>
                                    </div>
                                    <p class="help-text">Must be at least 8 characters</p>
                                    <x-input-error :messages="$errors->get('password')" class="text-danger" />
                                </div>

                                <!-- Confirm Password -->
                                <div class="mb-4">
                                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                                    <div class="input-wrapper">
                                        <input id="password_confirmation" type="password" 
                                            name="password_confirmation"
                                            class="form-control"
                                            placeholder="••••••••" required>
                                        <i class="fas fa-shield-alt input-icon"></i>
                                    </div>
                                </div>

                                <!-- Terms Checkbox -->
                                <div class="mb-4 remember-me">
                                    <input type="checkbox" name="terms" id="terms" 
                                        class="form-check-input">
                                    <label class="form-check-label" for="terms">
                                        I agree to receive travel updates and offers
                                    </label>
                                </div>

                                <div class="d-grid mb-4">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-user-plus me-2"></i>Create Account
                                    </button>
                                </div>

                                <div class="card-divider"></div>

                                <div class="text-center">
                                    <p class="mb-0">
                                        Already have an account?
                                        <a href="{{ route('login') }}" class="ms-1">
                                            Sign in
                                        </a>
                                    </p>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>