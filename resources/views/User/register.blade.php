<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>SFWR Register</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

    <!-- CSS -->
    @vite('resources/css/user/register.css')

</head>

<body>

    <!-- Background Shapes -->
    <div class="bg-shape shape1"></div>
    <div class="bg-shape shape2"></div>
    <div class="bg-shape shape3"></div>

    <section class="register-section">

        <!-- LEFT SIDE -->
        <div class="register-content">

            <div class="logo">
                <span>SFWR</span>
            </div>

            <div class="badge">
                Smart Sustainable Platform
            </div>

            <h1>
                Create Your <br>
                Smart Account
            </h1>

            <p>
                Join the Smart Food Waste Reducer platform and contribute
                towards sustainable food management and community impact.
            </p>

            <!-- Feature Cards -->
            <div class="feature-grid">

                <div class="feature-card">
                    <i class="fa-solid fa-user-shield"></i>
                    <h3>Secure Access</h3>
                    <p>Advanced authentication and protected user data.</p>
                </div>

                <div class="feature-card">
                    <i class="fa-solid fa-chart-line"></i>
                    <h3>Smart Dashboard</h3>
                    <p>Track food management activities efficiently.</p>
                </div>

                <div class="feature-card">
                    <i class="fa-solid fa-hand-holding-heart"></i>
                    <h3>Social Impact</h3>
                    <p>Help communities through food redistribution.</p>
                </div>

            </div>

        </div>

        <!-- RIGHT SIDE -->
        <div class="register-form-section">

            <div class="register-card">

                <div class="top-line"></div>

                <h2>Create Account</h2>

                <p class="subtitle">
                    Register to access the SFWR platform
                </p>

                <!-- Error Messages -->
                @if($errors->any())
                    <div style="background-color: #f8d7da; color: #721c24; padding: 12px 16px; border-radius: 6px; margin-bottom: 16px; border: 1px solid #f5c6cb;">
                        @foreach($errors->all() as $error)
                            <div style="font-size: 13px; margin-bottom: 5px;">
                                <i class="fas fa-exclamation-circle"></i> {{ $error }}
                            </div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('register.submit') }}" onsubmit="return validatePassword(event)">
                    @csrf

                    <!-- Name -->
                    <div class="input-group">
                        <label>Username</label>

                        <div class="input-wrapper">
                            <i class="fa-solid fa-user"></i>

                            <input
                                type="text"
                                name="name"
                                placeholder="Enter Username"
                                value="{{ old('name') }}"
                                required
                            />
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="input-group">
                        <label>Email Address</label>

                        <div class="input-wrapper">
                            <i class="fa-solid fa-envelope"></i>

                            <input
                                type="email"
                                name="email"
                                placeholder="Enter Email Address"
                                value="{{ old('email') }}"
                                required
                            />
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="input-group">
                        <label>Password</label>
                        <p style="font-size: 12px; color: #666; margin-bottom: 8px;">
                            Min 8 characters, Max 120 characters. Must include uppercase, lowercase, and special symbols.
                        </p>

                        <div class="input-wrapper">
                            <i class="fa-solid fa-lock"></i>

                            <input
                                type="password"
                                name="password"
                                id="password"
                                placeholder="Create Password"
                                required
                            />
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div class="input-group">
                        <label>Confirm Password</label>

                        <div class="input-wrapper">
                            <i class="fa-solid fa-key"></i>

                            <input
                                type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                placeholder="Confirm Password"
                                required
                            />
                        </div>
                    </div>

                    <!-- Options -->
                    <div class="options">

                        <label class="remember">
                            <input type="checkbox" required />
                            I agree to Terms & Conditions
                        </label>

                    </div>

                    <!-- Button -->
                    <button type="submit" class="register-btn">
                        <i class="fa-solid fa-user-plus"></i>
                        Create Account
                    </button>

                    <!-- Login Redirect -->
                    <div class="bottom-text">
                        Already have an account?
                        <a href="{{ route('login') }}">Login</a>
                    </div>

                </form>

            </div>

        </div>

    </section>

    <script>
        function validatePassword(event) {
            const password = document.getElementById('password').value;
            const passwordConfirm = document.getElementById('password_confirmation').value;
            
            // Check length
            if (password.length < 8) {
                alert('Min 8 characters, Max 120 characters. Must include uppercase, lowercase, and special symbols.');
                return false;
            }
            
            if (password.length > 120) {
                alert('Min 8 characters, Max 120 characters. Must include uppercase, lowercase, and special symbols.');
                return false;
            }
            
            // Check for uppercase
            if (!/[A-Z]/.test(password)) {
                alert('Min 8 characters, Max 120 characters. Must include uppercase, lowercase, and special symbols.');
                return false;
            }
            
            // Check for lowercase
            if (!/[a-z]/.test(password)) {
                alert('Min 8 characters, Max 120 characters. Must include uppercase, lowercase, and special symbols.');
                return false;
            }
            
            // Check for special characters
            const specialChars = '!@#$%^&*()-_=+[]{}:;\'",./<>?\\|`~';
            let hasSpecial = false;
            for (let char of password) {
                if (specialChars.includes(char)) {
                    hasSpecial = true;
                    break;
                }
            }
            
            if (!hasSpecial) {
                alert('Min 8 characters, Max 120 characters. Must include uppercase, lowercase, and special symbols.');
                return false;
            }
            
            // Check if passwords match
            if (password !== passwordConfirm) {
                alert('Passwords do not match!');
                return false;
            }
            
            return true;
        }
    </script>

</body>
</html> 