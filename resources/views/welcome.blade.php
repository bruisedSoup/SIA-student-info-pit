<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIS University - Welcome</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #6fa8dc 0%, #93c5fd 25%, #a5d6a7 50%, #fff59d 100%);
            min-height: 100vh;
            color: #2c3e50;
            overflow-x: hidden;
        }

        .container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Navigation Spacer */
        .nav-spacer {
            height: 3.625rem; /* h-14.5 equivalent (58px) */
            display: none;
        }

        @media (min-width: 1024px) {
            .nav-spacer {
                display: block;
            }
        }

        /* Navigation */
        .nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background: rgba(31, 41, 55, 1);
            transition: all 0.3s ease;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            text-decoration: none;
            text-shadow: 0 2px 4px rgba(255, 255, 255, 0.5);
        }

        .nav-links {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .nav-btn {
            padding: 0.5rem 1.25rem;
            border-radius: 0.5rem;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.3s ease;
            border: 1px solid transparent;
        }

        .nav-btn.login {
            background: linear-gradient(45deg, #2196f3, #42a5f5);
            color: white;
            border: none;
            box-shadow: 0 8px 25px rgba(33, 150, 243, 0.3);
        }

        .nav-btn.login:hover {
            background: linear-gradient(45deg, #1976d2, #1e88e5);
            transform: translateY(-3px);
            box-shadow: 0 12px 40px rgba(33, 150, 243, 0.4);
        }

        .nav-btn.register {
            background: linear-gradient(45deg, #fdd835, #fbc02d); /* vibrant yellows */
            color: white;
            border: none;
            box-shadow: 0 8px 25px rgba(253, 216, 53, 0.3);
        }

        .nav-btn.register:hover {
            background: linear-gradient(45deg, #fbc02d, #f9a825); /* deeper yellow/orange tones for hover */
            transform: translateY(-3px);
            box-shadow: 0 12px 40px rgba(251, 192, 45, 0.4); 
        }

        .nav-btn.dashboard {
            background: linear-gradient(45deg, #2196f3, #42a5f5);
            color: white;
            border: none;
            box-shadow: 0 4px 15px rgba(33, 150, 243, 0.3);
        }

        .nav-btn.dashboard:hover {
            background: linear-gradient(45deg, #1976d2, #1e88e5);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(33, 150, 243, 0.4);
        }

        /* Hero Section */
        .hero {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 8rem 2rem 4rem;
            position: relative;
            background-image: url('img/ustp_bg.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, 
                rgba(34, 139, 34, 0.1) 0%, 
                rgba(33, 150, 243, 0.1) 30%, 
                rgba(255, 235, 59, 0.1) 70%, 
                rgba(76, 175, 80, 0.1) 100%);
            backdrop-filter: blur(1px);
        }

        .hero-content {
            max-width: 800px;
            color: #2c3e50;
            animation: fadeInUp 1s ease-out;
            position: relative;
            z-index: 2;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 3rem;
            border-radius: 1.5rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            color: white;
            line-height: 1.1;
            text-shadow: 0 2px 4px rgba(255, 255, 255, 0.3);
        }

        .hero p {
            font-size: 1.25rem;
            margin-bottom: 3rem;
            opacity: 0.8;
            line-height: 1.6;
        }

        .cta-buttons {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .cta-btn {
            padding: 1rem 2rem;
            border-radius: 0.75rem;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .cta-btn.primary {
            background: linear-gradient(45deg, #fdd835, #fbc02d); /* vibrant yellows */
            color: white;
            border: none;
            box-shadow: 0 8px 25px rgba(253, 216, 53, 0.3); /* soft yellow glow */
        }


        .cta-btn.primary:hover {
            background: linear-gradient(45deg, #fbc02d, #f9a825); /* deeper yellow/orange tones for hover */
            transform: translateY(-3px);
            box-shadow: 0 12px 40px rgba(251, 192, 45, 0.4); /* stronger yellow glow */
        }


        .cta-btn.secondary {
            background: linear-gradient(45deg, #2196f3, #42a5f5);
            color: white;
            border: none;
            box-shadow: 0 8px 25px rgba(33, 150, 243, 0.3);
            
        }

        .cta-btn.secondary:hover {
            background: linear-gradient(45deg, #1976d2, #1e88e5);
            transform: translateY(-3px);
            box-shadow: 0 12px 40px rgba(33, 150, 243, 0.4);
        }

        /* Features Section */
        .features {
            padding: 4rem 2rem;
            background: rgba(31, 41, 55, 1);
        }


        .features-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .features h2 {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 700;
            color: white;
            margin-bottom: 3rem;
            text-shadow: 0 2px 4px rgba(255, 255, 255, 0.5);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .feature-card {
            background: white;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 1rem;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s ease;
            color: #2c3e50;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }

        .feature-card:hover {
            transform: translateY(-8px);
            background: rgba(255, 255, 255, 0.4);
            border-color: rgba(255, 255, 255, 0.6);
            box-shadow: 0 16px 48px rgba(0, 0, 0, 0.15);
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(45deg, #4caf50, #66bb6a);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 1.5rem;
            box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
        }

        .feature-card:nth-child(2) .feature-icon {
            background: linear-gradient(45deg, #2196f3, #42a5f5);
            box-shadow: 0 4px 15px rgba(33, 150, 243, 0.3);
        }

        .feature-card:nth-child(3) .feature-icon {
            background: linear-gradient(45deg, #ff9800, #ffb74d);
            box-shadow: 0 4px 15px rgba(255, 152, 0, 0.3);
        }

        .feature-card h3 {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .feature-card p {
            opacity: 0.8;
            line-height: 1.6;
        }

        /* Floating Elements */
        .floating-elements {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            overflow: hidden;
        }

        .floating-element {
            position: absolute;
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .floating-element:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 20%;
            left: 10%;
            background: linear-gradient(45deg, rgba(76, 175, 80, 0.2), rgba(129, 199, 132, 0.2));
            animation-delay: 0s;
        }

        .floating-element:nth-child(2) {
            width: 60px;
            height: 60px;
            top: 60%;
            right: 15%;
            background: linear-gradient(45deg, rgba(33, 150, 243, 0.2), rgba(66, 165, 245, 0.2));
            animation-delay: 2s;
        }

        .floating-element:nth-child(3) {
            width: 100px;
            height: 100px;
            bottom: 20%;
            left: 20%;
            background: linear-gradient(45deg, rgba(255, 235, 59, 0.2), rgba(255, 249, 196, 0.2));
            animation-delay: 4s;
        }

        /* Animations */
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

        @keyframes float {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            50% {
                transform: translateY(-20px) rotate(180deg);
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }

            .hero p {
                font-size: 1.1rem;
            }

            .hero-content {
                padding: 2rem;
            }

            .cta-buttons {
                flex-direction: column;
                align-items: center;
            }

            .cta-btn {
                width: 100%;
                max-width: 300px;
            }

            .nav-container {
                padding: 1rem;
            }

            .nav-links {
                gap: 0.5rem;
            }

            .nav-btn {
                padding: 0.4rem 1rem;
                font-size: 0.8rem;
            }
        }

        /* Dark mode simulation for user state */
        .user-authenticated .nav {
            background: rgba(44, 62, 80, 0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Navigation -->
        <nav class="nav">
            <div class="nav-container">
                <a href="#" class="logo">🎓 SIS University</a>
                <div class="nav-links" id="navLinks">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="nav-btn dashboard">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="nav-btn login">Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="nav-btn register">Register</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </nav>

        <!-- Floating Background Elements -->
        <div class="floating-elements">
            <div class="floating-element"></div>
            <div class="floating-element"></div>
            <div class="floating-element"></div>
        </div>

        <!-- Spacer for navigation (hidden on mobile, shown on desktop) -->
        <div class="nav-spacer"></div>

        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-content">
                <h1>Welcome to Your Academic Journey</h1>
                <p>Discover endless possibilities with our comprehensive university management system. Connect, learn, and excel in your educational pursuits.</p>
                <div class="cta-buttons">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="cta-btn primary">Go to Dashboard</a>
                        <a href="#features" class="cta-btn secondary">Explore Features</a>
                    @else
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="cta-btn primary">Get Started</a>
                        @endif
                        <a href="{{ route('login') }}" class="cta-btn secondary">Sign In</a>
                    @endauth
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="features" id="features">
            <div class="features-container">
                <h2>Why Choose SIS?</h2>
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">📚</div>
                        <h3>Comprehensive Learning</h3>
                        <p>Access a wide range of courses, resources, and materials designed to enhance your academic experience.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">👥</div>
                        <h3>Collaborative Environment</h3>
                        <p>Connect with peers, faculty, and staff through our integrated communication and collaboration tools.</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">📊</div>
                        <h3>Track Your Progress</h3>
                        <p>Monitor your academic performance with detailed analytics and personalized insights.</p>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script>
        // Add smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
        
        // Show/hide spacer based on window size
        function updateNavSpacer() {
            const navSpacer = document.querySelector('.nav-spacer');
            const hasLoginRoute = {{ Route::has('login') ? 'true' : 'false' }};
            
            if (hasLoginRoute) {
                navSpacer.style.display = window.innerWidth >= 1024 ? 'block' : 'none';
            } else {
                navSpacer.style.display = 'none';
            }
        }
        
        // Initialize on load
        window.addEventListener('load', updateNavSpacer);
        
        // Update on resize
        window.addEventListener('resize', updateNavSpacer);
    </script>
</body>
</html>     