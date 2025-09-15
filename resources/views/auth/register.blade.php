<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - SIS University</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2c3e50;
            position: relative;
            overflow: hidden;
        }

        /* Floating Background Elements */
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
            animation: float 8s ease-in-out infinite;
        }

        .floating-element:nth-child(1) {
            width: 120px;
            height: 120px;
            top: 10%;
            left: 10%;
            background: linear-gradient(45deg, rgba(76, 175, 80, 0.15), rgba(129, 199, 132, 0.15));
            animation-delay: 0s;
        }

        .floating-element:nth-child(2) {
            width: 80px;
            height: 80px;
            top: 70%;
            right: 15%;
            background: linear-gradient(45deg, rgba(33, 150, 243, 0.15), rgba(66, 165, 245, 0.15));
            animation-delay: 3s;
        }

        .floating-element:nth-child(3) {
            width: 150px;
            height: 150px;
            bottom: 10%;
            left: 20%;
            background: linear-gradient(45deg, rgba(255, 235, 59, 0.15), rgba(255, 249, 196, 0.15));
            animation-delay: 6s;
        }

        .floating-element:nth-child(4) {
            width: 60px;
            height: 60px;
            top: 30%;
            right: 30%;
            background: linear-gradient(45deg, rgba(156, 39, 176, 0.15), rgba(186, 104, 200, 0.15));
            animation-delay: 2s;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            33% {
                transform: translateY(-30px) rotate(120deg);
            }
            66% {
                transform: translateY(-15px) rotate(240deg);
            }
        }

        /* Register Container */
        .register-container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 1.5rem;
            padding: 3rem;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.1);
            position: relative;
            z-index: 10;
            animation: slideUp 0.8s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Header */
        .register-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .logo {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .register-title {
            font-size: 1.75rem;
            font-weight: 800;
            color: #2c3e50;
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 4px rgba(255, 255, 255, 0.3);
        }

        .register-subtitle {
            color: #374151;
            font-size: 0.9rem;
            opacity: 0.8;
        }

        /* Form Styling */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
        }

        .form-input {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 0.75rem;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            font-size: 0.9rem;
            color: #2c3e50;
            transition: all 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: rgba(76, 175, 80, 0.6);
            background: rgba(255, 255, 255, 0.3);
            box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
            transform: translateY(-2px);
        }

        .form-input::placeholder {
            color: rgba(44, 62, 80, 0.5);
        }

        /* Error Messages */
        .error-message {
            color: #ef4444;
            font-size: 0.8rem;
            margin-top: 0.25rem;
            background: rgba(239, 68, 68, 0.1);
            padding: 0.5rem;
            border-radius: 0.5rem;
            border-left: 3px solid #ef4444;
        }

        /* Success Message */
        .success-message {
            color: #10b981;
            font-size: 0.875rem;
            margin-bottom: 1.5rem;
            background: rgba(16, 185, 129, 0.1);
            padding: 0.75rem;
            border-radius: 0.5rem;
            border-left: 3px solid #10b981;
        }

        /* Button Styling */
        .form-actions {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-top: 1rem;
        }

        .login-link {
            text-align: center;
            margin-bottom: 1rem;
        }

        .login-link a {
            color: #374151;
            text-decoration: none;
            font-size: 0.875rem;
            opacity: 0.8;
            transition: all 0.3s ease;
        }

        .login-link a:hover {
            opacity: 1;
            color: #2c3e50;
        }

        .register-button {
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 0.75rem;
            background: linear-gradient(45deg, #fdd835, #fbc02d);
            color: white;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(253, 216, 53, 0.3);
            position: relative;
            overflow: hidden;
        }

        .register-button:hover {
            background: linear-gradient(45deg, #fbc02d, #f9a825);
            transform: translateY(-3px);
            box-shadow: 0 12px 40px rgba(251, 192, 45, 0.4);
        }

        .register-button:active {
            transform: translateY(-1px);
        }

        /* Responsive Design */
        @media (max-width: 640px) {
            .register-container {
                margin: 1rem;
                padding: 2rem;
            }

            .register-title {
                font-size: 1.5rem;
            }
        }

        /* Loading state */
        .register-button:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        .register-button.loading::after {
            content: '';
            width: 16px;
            height: 16px;
            border: 2px solid transparent;
            border-top: 2px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            display: inline-block;
            margin-left: 8px;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
    </style>
</head>
<body>
    <!-- Floating Background Elements -->
    <div class="floating-elements">
        <div class="floating-element"></div>
        <div class="floating-element"></div>
        <div class="floating-element"></div>
        <div class="floating-element"></div>
    </div>

    <!-- Register Container -->
    <div class="register-container">
        <div class="register-header">
            <div class="logo">🎓</div>
            <h1 class="register-title">Create Account</h1>
            <p class="register-subtitle">Join SIS University community</p>
        </div>

        <!-- Session Status -->
        @if (session('status'))
            <div class="success-message">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" id="registerForm">
            @csrf

            <!-- Name -->
            <div class="form-group">
                <label for="name" class="form-label">{{ __('Name') }}</label>
                <input 
                    id="name" 
                    class="form-input" 
                    type="text" 
                    name="name" 
                    value="{{ old('name') }}"
                    placeholder="Enter your full name"
                    required 
                    autofocus 
                    autocomplete="name"
                >
                @if ($errors->has('name'))
                    <div class="error-message">
                        {{ $errors->first('name') }}
                    </div>
                @endif
            </div>

            <!-- Email Address -->
            <div class="form-group">
                <label for="email" class="form-label">{{ __('Email') }}</label>
                <input 
                    id="email" 
                    class="form-input" 
                    type="email" 
                    name="email" 
                    value="{{ old('email') }}"
                    placeholder="Enter your email address"
                    required 
                    autocomplete="username"
                >
                @if ($errors->has('email'))
                    <div class="error-message">
                        {{ $errors->first('email') }}
                    </div>
                @endif
            </div>

            <!-- Password -->
            <div class="form-group">
                <label for="password" class="form-label">{{ __('Password') }}</label>
                <input 
                    id="password" 
                    class="form-input" 
                    type="password" 
                    name="password" 
                    placeholder="Create a password"
                    required 
                    autocomplete="new-password"
                >
                @if ($errors->has('password'))
                    <div class="error-message">
                        {{ $errors->first('password') }}
                    </div>
                @endif
            </div>

            <!-- Confirm Password -->
            <div class="form-group">
                <label for="password_confirmation" class="form-label">{{ __('Confirm Password') }}</label>
                <input 
                    id="password_confirmation" 
                    class="form-input" 
                    type="password" 
                    name="password_confirmation" 
                    placeholder="Confirm your password"
                    required 
                    autocomplete="new-password"
                >
                @if ($errors->has('password_confirmation'))
                    <div class="error-message">
                        {{ $errors->first('password_confirmation') }}
                    </div>
                @endif
            </div>

            <!-- Form Actions -->
            <div class="form-actions">
                <div class="login-link">
                    <a href="{{ route('login') }}">
                        {{ __('Already registered?') }}
                    </a>
                </div>

                <button type="submit" class="register-button" id="registerBtn">
                    {{ __('Register') }}
                </button>
            </div>
        </form>
    </div>

    <script>
        // Form submission handling
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const button = document.getElementById('registerBtn');
            button.classList.add('loading');
            button.disabled = true;
            button.innerHTML = '{{ __("Creating Account...") }}';
        });

        // Real-time validation
        const inputs = ['name', 'email', 'password', 'password_confirmation'];
        inputs.forEach(inputId => {
            document.getElementById(inputId).addEventListener('input', function() {
                const errorDiv = this.nextElementSibling;
                if (errorDiv && errorDiv.classList.contains('error-message')) {
                    errorDiv.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>