<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Midterm Rentals | Streamlined Stay Solutions</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #1873ba;
            --primary-dark: #115283ff;
            --secondary: #0B47A8;
            --dark: #111827;
            --light: #faf9f5;
            --gray: #6b7280;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: "Montserrat", sans-serif;
            line-height: 1.6;
            color: var(--dark);
            background-color: var(--light);
            scroll-behavior: smooth;
            overflow-x: hidden;
        }
        
        a {
            text-decoration: none;
            color: var(--primary);
        }
        
        .section-title {
            font-size: 2.6rem;
            margin-bottom: 30px;
            color: #2b376a;
            font-weight: 800;
            text-align: center;
            text-transform: uppercase;
        }
        
        .section-subtitle {
            font-size: 1.1rem;
            color: var(--dark);
            max-width: 1200px;
            margin: -20px auto 60px;
            text-align: center;
            line-height: 1.7;
        }

        /* Continuous animations */
        @keyframes breathe {
            0%, 100% { 
                transform: scale(1);
            }
            50% { 
                transform: scale(1.05);
            }
        }

        @keyframes float {
            0%, 100% { 
                transform: translateY(0px);
            }
            50% { 
                transform: translateY(-10px);
            }
        }

        @keyframes pulse {
            0%, 100% { 
                transform: scale(1);
            }
            50% { 
                transform: scale(1.02);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes shimmer {
            0% { 
                box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            }
            50% { 
                box-shadow: 0 12px 35px rgba(43, 55, 106, 0.15);
            }
            100% { 
                box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            }
        }

        @keyframes slideIn {
            from {
                transform: translateX(-30px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* Hero Section */
        .hero {
            position: relative;
            background: linear-gradient(rgba(43, 55, 106, 0), rgba(43, 55, 106, 1)), 
                        url('images/IMG_1614.JPG') no-repeat center center/cover;
            min-height: 75vh;
            display: flex;
            align-items: flex-end;
            justify-content: flex-start;
            color: #fff;
            margin-top: 0;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 900;
            text-transform: uppercase;
            margin-bottom: 15px;
            text-shadow: 0 2px 10px rgba(0,0,0,0.6);
            line-height: 1.2;
        }

        .hero-subtitle {
            font-size: 1.1rem;
            font-weight: 400;
            text-shadow: 0 2px 10px rgba(0,0,0,0.5);
            letter-spacing: 0.5px;
        }

        /* What is Midterm Rentals Section */
        .what-is-section {
            padding: 80px 0;
            background-color: #fff;
        }

        .content-box {
            background: var(--light);
            padding: 50px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.4s ease;
            animation: pulse 4s ease-in-out infinite;
        }

        .content-box:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 50px rgba(43, 55, 106, 0.2);
            animation: none;
        }

        .content-box p {
            font-size: 1.2rem;
            line-height: 2;
            color: #556799;
            text-align: center;
            margin: 0;
        }

        /* Rental Types Section */
        .rental-types-section {
            padding: 80px 0;
            background-color: #faf9f5;
        }

        .rental-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            margin-bottom: 30px;
            height: 100%;
            animation: shimmer 4s ease-in-out infinite;
        }

        .rental-card:nth-child(1) { animation-delay: 0s; }
        .rental-card:nth-child(2) { animation-delay: 0.5s; }
        .rental-card:nth-child(3) { animation-delay: 1s; }
        .rental-card:nth-child(4) { animation-delay: 1.5s; }

        .rental-card:hover {
            transform: translateY(-15px) scale(1.03);
            box-shadow: 0 20px 45px rgba(43, 55, 106, 0.2);
            animation: none;
        }

        .rental-card-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            transition: all 0.4s ease;
        }

        .rental-card:hover .rental-card-image {
            transform: scale(1.1);
        }

        .rental-card-content {
            padding: 30px;
        }

        .rental-card-content h3 {
            color: #2b376a;
            font-weight: 700;
            margin-bottom: 15px;
            font-size: 1.5rem;
            transition: all 0.3s ease;
        }

        .rental-card:hover .rental-card-content h3 {
            transform: translateX(5px);
        }

        .rental-card-content p {
            color: #556799;
            margin: 0;
            line-height: 1.8;
            font-size: 1.05rem;
        }

        /* Why Choose Section */
        .why-choose-section {
            padding: 80px 0;
            background-color: #fff;
        }

        .why-content-wrapper {
            display: flex;
            align-items: center;
            gap: 50px;
        }

        .why-image-container {
            flex: 1;
            animation: float 5s ease-in-out infinite;
        }

        .why-image {
            width: 100%;
            height: auto;
            border-radius: 15px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
            transition: all 0.4s ease;
        }

        .why-image:hover {
            transform: scale(1.05) rotate(2deg);
            box-shadow: 0 25px 60px rgba(43, 55, 106, 0.3);
        }

        .why-text-content {
            flex: 1;
        }

        .why-text-content h2 {
            font-size: 2.6rem;
            margin-bottom: 20px;
            color: #2b376a;
            font-weight: 800;
        }

        .why-text-content h3 {
            font-size: 1.5rem;
            color: #556799;
            margin-bottom: 25px;
            font-weight: 600;
        }

        .why-text-content p {
            font-size: 1.1rem;
            line-height: 1.9;
            color: #556799;
            margin: 0;
        }

        /* Locations Section */
        .locations-section {
            padding: 80px 0;
            background-color: #faf9f5;
        }

        .location-wrapper {
            display: flex;
            align-items: center;
            gap: 50px;
            margin-top: 40px;
        }

        .location-text-content {
            flex: 1;
        }

        .location-text-content p {
            font-size: 1.2rem;
            line-height: 2;
            color: #556799;
        }

        .location-image-container {
            flex: 1;
            animation: float 5s ease-in-out infinite;
            animation-delay: 0.5s;
        }

        .location-image {
            width: 100%;
            height: auto;
            border-radius: 15px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
            transition: all 0.4s ease;
        }

        .location-image:hover {
            transform: scale(1.05) rotate(-2deg);
            box-shadow: 0 25px 60px rgba(43, 55, 106, 0.3);
        }

        /* Features Section */
        .features-section {
            padding: 80px 0;
            background-color: #fff;
        }

        .feature-item {
            perspective: 1000px;
            margin-bottom: 30px;
            animation: float 5s ease-in-out infinite;
        }

        .feature-item:nth-child(2) {
            animation-delay: 0.5s;
        }

        .feature-item:nth-child(3) {
            animation-delay: 1s;
        }

        .feature-item:nth-child(4) {
            animation-delay: 1.5s;
        }

        .feature-item:nth-child(5) {
            animation-delay: 2s;
        }

        .feature-item:nth-child(6) {
            animation-delay: 2.5s;
        }

        .flip-card-inner {
            position: relative;
            width: 100%;
            height: 200px;
            text-align: center;
            transition: transform 0.6s;
            transform-style: preserve-3d;
            border-radius: 15px;
        }

        .feature-item:hover .flip-card-inner {
            transform: rotateY(180deg);
        }

        .flip-card-front, .flip-card-back {
            position: absolute;
            width: 100%;
            height: 100%;
            backface-visibility: hidden;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        .flip-card-front {
            background: white;
        }

        .flip-card-back {
            background: linear-gradient(135deg, #2b376a 0%, #556799 100%);
            color: white;
            transform: rotateY(180deg);
        }

        .feature-icon {
            font-size: 3rem;
            color: #2b376a;
            margin-bottom: 15px;
            animation: pulse 2s ease-in-out infinite;
        }

        .flip-card-front h3 {
            font-size: 1.3rem;
            color: #2b376a;
            font-weight: 700;
            margin: 0;
        }

        .flip-card-back p {
            font-size: 1.05rem;
            line-height: 1.6;
            margin: 0;
        }

        /* CTA Banner */
        .cta-banner {
            background: linear-gradient(135deg, #2b376a 0%, #556799 100%);
            padding: 80px 0;
            text-align: center;
            color: white;
        }

        .cta-banner h2 {
            font-size: 2.8rem;
            margin-bottom: 20px;
            font-weight: 800;
        }

        .cta-banner p {
            font-size: 1.3rem;
            margin-bottom: 40px;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }

        .cta-btn {
            background: white;
            color: #2b376a;
            padding: 18px 50px;
            border-radius: 50px;
            font-size: 1.2rem;
            font-weight: 700;
            display: inline-block;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            animation: pulse 3s ease-in-out infinite;
        }

        .cta-btn:hover {
            transform: scale(1.15);
            box-shadow: 0 15px 40px rgba(0,0,0,0.4);
            color: #2b376a;
            animation: none;
        }

        /* Contact Section */
        .contact-us {
            padding: 80px 0;
        }

        .contact-info h2 {
            color: #2b376a;
            margin-bottom: 30px;
            font-size: 2.2rem;
        }

        .contact-details p {
            font-size: 1.1rem;
            margin-bottom: 15px;
            color: #556799;
            transition: all 0.3s ease;
        }

        .contact-details p:hover {
            transform: translateX(10px);
            color: #2b376a;
        }

        .corporate-form {
            max-width: 100%;
            animation: float 6s ease-in-out infinite;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #2b376a;
            outline: none;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(43, 55, 106, 0.2);
        }

        .submit-btn {
            background-color: #2b376a;
            color: white;
            border: none;
            padding: 12px 30px;
            font-size: 1.1rem;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .submit-btn:hover {
            background-color: #556799;
            transform: scale(1.1);
            box-shadow: 0 8px 20px rgba(43, 55, 106, 0.4);
        }

        @media (max-width: 991px) {
            .why-content-wrapper,
            .location-wrapper {
                flex-direction: column;
            }

            .why-content-wrapper.reverse {
                flex-direction: column-reverse;
            }
        }

        @media (max-width: 768px) {
            .hero {
                min-height: 60vh;
            }
            
            .hero-title {
                font-size: 2rem;
                letter-spacing: 2px;
            }
            
            .hero-subtitle {
                font-size: 1rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .contact-info {
                margin-bottom: 40px;
                text-align: center;
            }

            .why-text-content h2 {
                font-size: 2rem;
                text-align: center;
            }

            .why-text-content h3 {
                font-size: 1.3rem;
                text-align: center;
            }

            .why-text-content p,
            .location-text-content p {
                text-align: center;
            }
        }

        @media (max-width: 480px) {
            .hero-title {
                font-size: 1.8rem;
                line-height: 1.2;
                letter-spacing: 1px;
            }
            
            .hero-subtitle {
                font-size: 0.95rem;
            }

            .section-title {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
<!-- Always include both -->
<div class="nav-desktop">
  <?php include 'navbar.php'; ?>
</div>

<div class="nav-mobile">
  <?php include 'nav-mobile.php'; ?>
</div>

<style>
/* Hide one based on screen size */
.nav-mobile { display: none; }
@media (max-width: 991px) {
  .nav-desktop { display: none; }
  .nav-mobile { display: block; }
}
</style>

<!-- Hero Section -->
<section class="hero" id="home">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">Midterm Rentals</h1>
            <p class="hero-subtitle">Perfect Stay For Any Occasion</p>
        </div>
    </div>
</section>

<!-- What is Midterm Rentals Section -->
<section class="what-is-section" id="what-is">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">What Are Midterm Rentals?</h2>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="content-box">
                    <p>Midterm rentals bridge the gap between short-term vacation stays and long-term leases. Perfect for stays ranging from one month to several months, our fully furnished properties provide the comfort and convenience you need, whether you're on vacation, traveling for work, relocating, or on a military TDY assignment.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Rental Types Section -->
<section class="rental-types-section" id="rental-types">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">Our Rental Solutions</h2>
                <p class="section-subtitle">Tailored Accommodations For Every Need</p>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6">
                <div class="rental-card">
                    <img src="https://streamlinedstays.com/wp-content/uploads/2024/07/gd411f9aaaeaf04bfb357d37256674b7d850e3ffab5d55ba8e4d4b4a2d246ac6f798fcffc3fd2f56a080ed404aa1950fdc8a1d9b3112c324080d835b054f2da58_1280-3577655.jpg" alt="Vacation Rental" class="rental-card-image">
                    <div class="rental-card-content">
                        <h3><i class="fas fa-umbrella-beach"></i> Vacation</h3>
                        <p>Located near prime locations, you are in close proximity to the city's main attractions</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="rental-card">
                    <img src="https://streamlinedstays.com/wp-content/uploads/2024/07/pexels-photo-936720-936720.jpg" alt="Corporate Travel" class="rental-card-image">
                    <div class="rental-card-content">
                        <h3><i class="fas fa-briefcase"></i> Corporate Travel</h3>
                        <p>With multiple rental properties and ultra fast WiFi we make it easy to keep the whole team plugged in</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="rental-card">
                    <img src="https://streamlinedstays.com/wp-content/uploads/2024/06/3-Miles-From-Chandler-Airport-Center-23.jpeg" alt="Stay Longer" class="rental-card-image">
                    <div class="rental-card-content">
                        <h3><i class="fas fa-calendar-alt"></i> Stay Longer</h3>
                        <p>Whether you are with us for days or weeks we look forward to providing you the best apartment rental experience</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="rental-card">
                    <img src="https://streamlinedstays.com/wp-content/uploads/2024/07/pexels-photo-7985795-7985795.jpg" alt="Military TDY" class="rental-card-image">
                    <div class="rental-card-content">
                        <h3><i class="fas fa-shield-alt"></i> Military TDY</h3>
                        <p>With prime locations close to military bases, we can provide the perfect long term rental for your next TDY</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="why-choose-section" id="why-choose">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">Why Rent Our Properties</h2>
            </div>
        </div>
        <div class="why-content-wrapper">
            <div class="why-image-container">
                <img src="https://streamlinedstays.com/wp-content/uploads/2023/12/23-web-or-mls-DSC_6690.jpg" alt="Property Interior" class="why-image">
            </div>
            <div class="why-text-content">
                <h2>Why 3S?</h2>
                <h3>Why Rent Our Properties</h3>
                <p>3S specializes in delivering seamless and fully furnished housing solutions for insurance relocations, travel nurses, corporate personnel, and beyond. Experience comfort and convenience like never before.</p>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section" id="features">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">What Makes Us Different</h2>
                <p class="section-subtitle">Premium Amenities & Services</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 col-lg-4 feature-item">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <div class="feature-icon"><i class="fas fa-couch"></i></div>
                        <h3>Fully Furnished</h3>
                    </div>
                    <div class="flip-card-back">
                        <p>Move-in ready with quality furniture, linens, kitchenware, and everything you need</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 feature-item">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <div class="feature-icon"><i class="fas fa-wifi"></i></div>
                        <h3>Ultra-Fast WiFi</h3>
                    </div>
                    <div class="flip-card-back">
                        <p>High-speed internet to keep you connected for work or entertainment</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 feature-item">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <div class="feature-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <h3>Prime Locations</h3>
                    </div>
                    <div class="flip-card-back">
                        <p>Properties near attractions, military bases, corporate centers, and essential services</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 feature-item">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <div class="feature-icon"><i class="fas fa-calendar-check"></i></div>
                        <h3>Flexible Terms</h3>
                    </div>
                    <div class="flip-card-back">
                        <p>Stay for weeks or months with rental terms that fit your schedule</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 feature-item">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <div class="feature-icon"><i class="fas fa-bolt"></i></div>
                        <h3>Utilities Included</h3>
                    </div>
                    <div class="flip-card-back">
                        <p>No hidden costs - electricity, water, WiFi, and more are included</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 feature-item">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <div class="feature-icon"><i class="fas fa-headset"></i></div>
                        <h3>24/7 Support</h3>
                    </div>
                    <div class="flip-card-back">
                        <p>Our team is always available to ensure your stay is seamless</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Locations Section -->
<section class="locations-section" id="locations">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">Our Locations</h2>
                <p class="section-subtitle">Property Locations</p>
            </div>
        </div>
        <div class="location-wrapper">
            <div class="location-text-content">
                <p>With 3S, clients aren't just renting property; they're investing in a life filled with awe-inspiring locations and luxurious living. This company's unwavering commitment to extraordinary locations and superior quality makes it a top choice for those seeking the pinnacle of real estate excellence.</p>
            </div>
            <div class="location-image-container">
                <img src="https://streamlinedstays.com/wp-content/uploads/2024/09/1310-S-Pima-11-39.webp" alt="Property Location" class="location-image">
            </div>
        </div>
    </div>
</section>

<!-- CTA Banner -->
<section class="cta-banner">
    <div class="container">
        <h2>Find Your Perfect Home</h2>
        <p>Discover our featured listings and experience comfort, convenience, and quality in every stay.</p>
        <a href="#contact" class="cta-btn">Contact Us Today</a>
    </div>
</section>

<!-- Contact Section -->
<section class="contact-us" id="contact">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 contact-info">
                <h2>Contact Us</h2>
                <div class="contact-details">
                    <p><strong>Email:</strong> housing@streamlinedstays.com</p>
                    <p><strong>Phone:</strong> (813) 733-6115</p>
                </div>
            </div>
            <div class="col-lg-6 contact-form">
                <form class="corporate-form">
                    <div class="form-group">
                        <input type="text" id="name" name="name" placeholder="Your Name *" required>
                    </div>
                    <div class="form-group">
                        <input type="tel" id="phone" name="phone" placeholder="Phone Number">
                    </div>
                    <div class="form-group">
                        <input type="email" id="email" name="email" placeholder="Email *" required>
                    </div>
                    <div class="form-group">
                        <textarea id="message" name="message" rows="5" placeholder="Message"></textarea>
                    </div>
                    <button type="submit" class="submit-btn">SEND NOW</button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<?php include 'footer.php';?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Form submission
    document.querySelector('.corporate-form').addEventListener('submit', (e) => {
        e.preventDefault();
        alert('Thank you for contacting us! We will respond to your midterm rental inquiry as soon as possible.');
        e.target.reset();
    });

    // Smooth scrolling for anchor links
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

    // Add scroll animation for elements
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Observe all cards and sections
    document.querySelectorAll('.rental-card, .feature-item, .content-box').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });
</script>

</body>
</html>