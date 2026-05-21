<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Food Waste Reducer</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

    <!-- CSS -->
    <!-- <link rel="stylesheet" href="{{ asset('css/home.css') }}"> -->
     @vite('resources/css/user/home.css')
</head>

<body>

    <!-- Background Decorations -->
    <div class="bg-shape shape1"></div>
    <div class="bg-shape shape2"></div>

    <!-- ================= HERO SECTION ================= -->

    <section class="hero-section">

        <!-- LEFT -->
        <div class="hero-content">

            <div class="logo">
                <span>SFWR</span>
            </div>

            <div class="badge">
                Smart Sustainable Platform
            </div>

            <h1>
                Smart Food <br>
                Waste Reducer
            </h1>

            <p>
                A modern food waste management platform designed to reduce
                surplus food wastage by connecting organizations,
                restaurants, and communities efficiently.
            </p>

            <!-- Feature Cards -->
            <div class="feature-grid">

                <div class="feature-card">
                    <i class="fa-solid fa-recycle"></i>
                    <h3>Waste Reduction</h3>
                    <p>Minimize food disposal and improve sustainability.</p>
                </div>

                <div class="feature-card">
                    <i class="fa-solid fa-bolt"></i>
                    <h3>Real-Time Tracking</h3>
                    <p>Track food availability instantly and efficiently.</p>
                </div>

                <div class="feature-card">
                    <i class="fa-solid fa-earth-americas"></i>
                    <h3>Community Impact</h3>
                    <p>Help communities through better food redistribution.</p>
                </div>

            </div>

        </div>

        <!-- RIGHT LOGIN -->
        <div class="login-section">

            <div class="login-card">

                <div class="top-line"></div>

                <h2>Welcome Back</h2>

                <p class="subtitle">
                    Login to access your dashboard
                </p>

                <!-- Success Message -->
                @if(session('success'))
                    <div style="background-color: #d4edda; color: #155724; padding: 12px 16px; border-radius: 6px; margin-bottom: 16px; border: 1px solid #c3e6cb; font-size: 14px;">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif

                <!-- Error Messages -->
                @if($errors->any())
                    <div style="background-color: #f8d7da; color: #721c24; padding: 12px 16px; border-radius: 6px; margin-bottom: 16px; border: 1px solid #f5c6cb;">
                        @foreach($errors->all() as $error)
                            <div style="font-size: 14px; margin-bottom: 5px;">
                                <i class="fas fa-exclamation-circle"></i> {{ $error }}
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- Login Error -->
                @if(session('error'))
                    <div style="background-color: #f8d7da; color: #721c24; padding: 12px 16px; border-radius: 6px; margin-bottom: 16px; border: 1px solid #f5c6cb;">
                        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                    </div>
                @endif

                <!-- @if(session('popup'))
                    <script>
                        window.onload = function() {
                            alert({{ json_encode(session('popup')) }});
                        };
                    </script>
                @endif -->
                @if(session('popup'))
                <script>
                    window.onload = function() {
                        alert({{ json_encode(session('popup')) }});
                    };
                </script>
            @endif


                <form method="POST" action="{{ route('login.submit') }}">
                    @csrf

                    <div class="input-group">
                        <label>Username</label>
                        <input
                            type="text"
                            name="username"
                            placeholder="Username"
                            value="{{ old('username') }}"
                            required
                        >
                    </div>

                    <div class="input-group">
                        <label>Password</label>

                         <input
                            type="password"
                            name="password"
                            placeholder="Enter Password"
                            required
                            >
                    </div>

                    <div class="options">
                        <label>
                            <input type="checkbox">
                            Remember me
                        </label>

                        <a href="#">Forgot Password?</a>
                    </div>

                    <button class="login-btn">
                        Login
                    </button>
                    <div class="bottom-text">
                        Don't have an account?
                    <a href="{{ route('register') }}">Register</a>
                    </div>

                </form>

            </div>

        </div>

    </section>

    <!-- ================= CONTACT SECTION ================= -->

    <section class="contact-section">

        <div class="contact-header">
            <h2>Contact & Location</h2>

            <p>
                Reach out to us for support, collaboration,
                or sustainability initiatives.
            </p>
        </div>

        <div class="contact-container">

            <!-- Contact Form -->
            <div class="contact-card">

                <h3>Get In Touch</h3>

                <form>

                    <div class="contact-input">
                        <input type="text" placeholder="Full Name">
                    </div>

                    <div class="contact-input">
                        <input type="email" placeholder="Email Address">
                    </div>

                    <div class="contact-input">
                        <textarea
                            rows="5"
                            placeholder="Your Message"
                        ></textarea>
                    </div>

                    <button class="send-btn">
                        Send Message
                    </button>

                </form>

            </div>

            <!-- Map -->
            <div class="map-card">

                <h3>Our Location</h3>

                <div class="map-container">

                    <iframe
                        src="https://maps.google.com/maps?q=SRH%20Campus%20Munich&t=&z=13&ie=UTF8&iwloc=&output=embed"
                        allowfullscreen=""
                        loading="lazy">
                    </iframe>

                </div>

                <div class="location-info">
                    <i class="fa-solid fa-location-dot"></i>
                    SRH Campus Munich, Germany
                </div>

            </div>

        </div>

    </section>

</body>
</html>