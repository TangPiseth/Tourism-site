<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Cambodia Travel</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #10b981;
            --primary-light: rgba(16, 185, 129, 0.1);
            --secondary: #0f172a;
            --accent: #f59e0b;
            --danger: #ef4444;
            --info: #3b82f6;
            --dark: #1e293b;
            --light: #f8fafc;
            --gray: #64748b;
            --gray-light: #e2e8f0;
            --gray-lighter: #f1f5f9;
            
            --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.05);
            --shadow: 0 1px 3px rgba(0, 0, 0, 0.1), 0 1px 2px rgba(0, 0, 0, 0.06);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
            color: var(--dark);
            line-height: 1.6;
        }
        
        /* Header Styles */
        .dashboard-header {
            background: linear-gradient(135deg, var(--primary), #059669);
            color: white;
            padding: 1.5rem 2rem;
            box-shadow: var(--shadow-md);
            position: relative;
            z-index: 10;
            margin-bottom: 2rem;
            border-radius: 0.5rem;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .dashboard-title {
            font-size: 1.75rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin: 0;
            color: white;
        }
        
        .header-actions {
            display: flex;
            align-items: center;
            gap: 2rem;
        }
        
        .datetime-display {
            text-align: right;
        }
        
        .datetime-display .time {
            font-size: 1.25rem;
            font-weight: 700;
        }
        
        .datetime-display .date {
            font-size: 0.875rem;
            opacity: 0.9;
        }
        
        .user-welcome {
            display: flex;
            flex-direction: column;
        }
        
        .greeting {
            font-size: 0.75rem;
            opacity: 0.9;
        }
        
        .username {
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .logout-btn {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background-color: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .logout-btn:hover {
            background-color: rgba(255, 255, 255, 0.25);
            transform: translateY(-1px);
        }
        
        /* Stats Cards */
        .stats-section {
            margin-bottom: 2rem;
        }
        
        .section-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
        }
        
        .stat-card {
            background-color: white;
            border-radius: 0.75rem;
            padding: 1.5rem;
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background-color: var(--primary);
        }
        
        .stat-card.attractions::before { background: linear-gradient(90deg, #d97706, #eab308); }
        .stat-card.accommodations::before { background: linear-gradient(90deg, #db2777, #ef4444); }
        .stat-card.provinces::before { background: linear-gradient(90deg, #2563eb, #3b82f6); }
        .stat-card.users::before { background: linear-gradient(90deg, #8b5cf6, #d946ef); }
        .stat-card.reviews::before { background: linear-gradient(90deg, #059669, #10b981); }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            color: white;
            font-size: 1.5rem;
        }
        
        .stat-card.attractions .stat-icon { background: linear-gradient(135deg, #d97706, #eab308); }
        .stat-card.accommodations .stat-icon { background: linear-gradient(135deg, #db2777, #ef4444); }
        .stat-card.provinces .stat-icon { background: linear-gradient(135deg, #2563eb, #3b82f6); }
        .stat-card.users .stat-icon { background: linear-gradient(135deg, #8b5cf6, #d946ef); }
        .stat-card.reviews .stat-icon { background: linear-gradient(135deg, #059669, #10b981); }
        
        .stat-info {
            flex-grow: 1;
        }
        
        .stat-value {
            font-size: 2.25rem;
            font-weight: 700;
            line-height: 1;
            margin-bottom: 0.75rem;
            color: var(--dark);
        }
        
        .stat-label {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.25rem;
            color: var(--dark);
        }
        
        .stat-description {
            font-size: 0.875rem;
            color: var(--gray);
            margin-bottom: 1.5rem;
        }
        
        .stat-action {
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            padding-top: 1rem;
            border-top: 1px solid var(--gray-light);
            margin-top: auto;
            transition: all 0.2s;
        }
        
        .stat-action:hover {
            color: var(--dark);
        }
        
        .stat-card.attractions .stat-action { color: #d97706; }
        .stat-card.accommodations .stat-action { color: #db2777; }
        .stat-card.provinces .stat-action { color: #2563eb; }
        .stat-card.users .stat-action { color: #8b5cf6; }
        .stat-card.reviews .stat-action { color: #059669; }
        
        /* Activity Log */
        .activity-section {
            background-color: white;
            border-radius: 0.75rem;
            padding: 1.5rem;
            box-shadow: var(--shadow);
            margin-bottom: 2rem;
        }
        
        .activity-container {
            max-height: 500px;
            overflow-y: auto;
            padding-right: 0.75rem;
        }
        
        .activity-item {
            display: flex;
            gap: 1rem;
            padding: 1.25rem 0;
            border-bottom: 1px solid var(--gray-light);
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1rem;
            flex-shrink: 0;
        }
        
        .activity-icon.success { background: linear-gradient(135deg, #059669, #10b981); }
        .activity-icon.warning { background: linear-gradient(135deg, #d97706, #f59e0b); }
        .activity-icon.danger { background: linear-gradient(135deg, #db2777, #ef4444); }
        .activity-icon.primary { background: linear-gradient(135deg, #2563eb, #3b82f6); }
        
        .activity-content {
            flex-grow: 1;
        }
        
        .activity-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.75rem;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        
        .activity-description {
            font-weight: 500;
            color: var(--dark);
        }
        
        .activity-badge {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
            border-radius: 20px;
            font-weight: 500;
        }
        
        .activity-badge.success { background-color: rgba(16, 185, 129, 0.1); color: #059669; }
        .activity-badge.warning { background-color: rgba(245, 158, 11, 0.1); color: #d97706; }
        .activity-badge.danger { background-color: rgba(239, 68, 68, 0.1); color: #dc2626; }
        .activity-badge.primary { background-color: rgba(37, 99, 235, 0.1); color: #2563eb; }
        
        .activity-meta {
            display: flex;
            gap: 1.5rem;
            align-items: center;
            font-size: 0.813rem;
            color: var(--gray);
        }
        
        .activity-user, .activity-time {
            display: flex;
            align-items: center;
            gap: 0.35rem;
        }
        
        .current-status {
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 0.5rem;
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        /* Responsive Styles */
        @media (max-width: 992px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            .header-actions {
                width: 100%;
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            .datetime-display {
                text-align: left;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 576px) {
            .dashboard-header {
                padding: 1.25rem;
            }
            
            .activity-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
            
            .activity-meta {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.25rem;
            }
            
            .current-status {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <!-- Top Header -->
        <div class="dashboard-header">
            <div class="header-content">
                <h1 class="dashboard-title">
                    <i class="fas fa-gauge-high"></i>
                    <span>Admin Dashboard</span>
                </h1>
                
                <div class="header-actions">
                    <div class="datetime-display">
                        <div class="time">{{ now()->setTimezone('Asia/Phnom_Penh')->format('H:i') }}</div>
                        <div class="date">{{ now()->setTimezone('Asia/Phnom_Penh')->format('l, F j') }}</div>
                    </div>
                    
                    <div class="user-welcome">
                        <span class="greeting">Welcome,</span>
                        <span class="username">{{ Auth::user()->name }}</span>
                    </div>
                    
                    <div class="current-status">
                        <span>Current Date and Time (GMT+7):</span>
                        <strong>{{ now()->setTimezone('Asia/Phnom_Penh')->format('Y-m-d H:i:s') }}</strong>
                        <span class="mx-2">|</span>
                        <span>User:</span>
                        <strong>{{  Auth::user()->name }}</strong>
                    </div>
                    
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="logout-btn">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Main Dashboard Content -->
        <div class="dashboard-content">
            <!-- Stats Overview -->
            <section class="stats-section">
                <h2 class="section-title">
                    <i class="fas fa-chart-simple me-2"></i>
                    System Overview
                </h2>
                
                <div class="stats-grid">
                    <!-- Attractions Card -->
                    <div class="stat-card attractions">
                        <div class="stat-icon">
                            <i class="fas fa-landmark"></i>
                        </div>
                        <div class="stat-info">
                            <div class="stat-value">{{ $attractionsCount }}</div>
                            <div class="stat-label">Attractions</div>
                            <div class="stat-description">Total Listed Places</div>
                        </div>
                        <a href="{{ route('admin.attractions.index') }}" class="stat-action">
                            <span>Manage</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                    
                    <!-- Accommodations Card -->
                    <div class="stat-card accommodations">
                        <div class="stat-icon">
                            <i class="fas fa-hotel"></i>
                        </div>
                        <div class="stat-info">
                            <div class="stat-value">{{ $accommodationsCount }}</div>
                            <div class="stat-label">Accommodations</div>
                            <div class="stat-description">Hotels & Stays</div>
                        </div>
                        <a href="{{ route('admin.accommodations.index') }}" class="stat-action">
                            <span>Manage</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                    
                    <!-- Provinces Card -->
                    <div class="stat-card provinces">
                        <div class="stat-icon">
                            <i class="fas fa-globe-asia"></i>
                        </div>
                        <div class="stat-info">
                            <div class="stat-value">{{ $provincesCount }}</div>
                            <div class="stat-label">Provinces</div>
                            <div class="stat-description">Regional Coverage</div>
                        </div>
                        <a href="{{ route('admin.provinces.index') }}" class="stat-action">
                            <span>Manage</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                    
                    <!-- Users Card -->
                    <div class="stat-card users">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-info">
                            <div class="stat-value">{{ $usersCount }}</div>
                            <div class="stat-label">Users</div>
                            <div class="stat-description">Registered Accounts</div>
                        </div>
                        <a href="{{ route('admin.users.index') }}" class="stat-action">
                            <span>Manage</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                    
                    <!-- Reviews Card -->
                    <div class="stat-card reviews">
                        <div class="stat-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="stat-info">
                            <div class="stat-value">{{ $reviewsCount }}</div>
                            <div class="stat-label">Reviews</div>
                            <div class="stat-description">User Feedback</div>
                        </div>
                        <a href="{{ route('admin.reviews.index') }}" class="stat-action">
                            <span>Manage</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </section>
            
            <!-- Activity Log -->
            <section class="activity-section">
                <h2 class="section-title mb-4">
                    <i class="fas fa-history me-2"></i>
                    System Activity Log
                </h2>
                
                <div class="activity-container">
                    @foreach($activities as $activity)
                    <div class="activity-item">
                        <div class="activity-icon {{ $activity->type_color }}">
                            <i class="fas fa-{{ $activity->icon }}"></i>
                        </div>
                        
                        <div class="activity-content">
                            <div class="activity-header">
                                <span class="activity-description">{{ $activity->description }}</span>
                                <span class="activity-badge {{ $activity->type_color }}">{{ $activity->model }}</span>
                            </div>
                            
                            <div class="activity-meta">
                                <span class="activity-user">
                                    <i class="fas fa-user-circle"></i>
                                    {{ $activity->user->name }}
                                </span>
                                <span class="activity-time">
                                    <i class="fas fa-clock"></i>
                                    {{ $activity->created_at->setTimezone('Asia/Phnom_Penh')->format('M j, Y \a\t g:i A') }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </section>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>