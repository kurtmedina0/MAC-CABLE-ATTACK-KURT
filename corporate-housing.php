<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Corporate Housing | Streamlined Stay Solutions</title>
    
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

        /* What is Corporate Housing Section */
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

        /* Why Choose Section */
        .why-choose-section {
            padding: 80px 0;
            background-color: #faf9f5;
        }

        .subtitle {
            font-size: 1.5rem;
            margin-top: -20px;
            margin-bottom: 60px;
            color: #555555;
            text-align: center;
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

        /* Corporate Housing Situations Section */
        .situations-section {
            padding: 80px 0;
            background-color: #fff;
        }

        .situation-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 40px;
            transition: all 0.4s ease;
            animation: shimmer 4s ease-in-out infinite;
        }

        .situation-card:nth-child(1) { animation-delay: 0s; }
        .situation-card:nth-child(2) { animation-delay: 1s; }
        .situation-card:nth-child(3) { animation-delay: 2s; }
        .situation-card:nth-child(4) { animation-delay: 3s; }

        .situation-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 50px rgba(43, 55, 106, 0.2);
            animation: none;
        }

        .situation-img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            transition: all 0.5s ease;
        }

        .situation-card:hover .situation-img {
            transform: scale(1.1);
        }

        .situation-content {
            padding: 35px;
        }

        .situation-content h3 {
            color: #2b376a;
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: 15px;
            transition: all 0.3s ease;
        }

        .situation-card:hover .situation-content h3 {
            color: #556799;
            transform: translateX(5px);
        }

        .situation-content p {
            color: #556799;
            font-size: 1.05rem;
            line-height: 1.8;
            margin: 0;
        }

        /* How It Works Section */
        .how-it-works-section {
            padding: 80px 0;
            background-color: #e6e3d8;
        }

        .step-item {
            margin-bottom: 30px;
            text-align: center;
            animation: float 6s ease-in-out infinite;
        }

        .step-item:nth-child(1) { animation-delay: 0s; }
        .step-item:nth-child(2) { animation-delay: 0.5s; }
        .step-item:nth-child(3) { animation-delay: 1s; }
        .step-item:nth-child(4) { animation-delay: 1.5s; }

        .step-number {
            width: 80px;
            height: 80px;
            background-color: #2b376a;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            font-weight: bold;
            margin: 0 auto 25px;
            transition: all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            box-shadow: 0 5px 15px rgba(43, 55, 106, 0.3);
            animation: pulse 3s ease-in-out infinite;
        }

        .step-item:hover .step-number {
            transform: rotate(360deg) scale(1.2);
            background-color: #556799;
            box-shadow: 0 10px 30px rgba(43, 55, 106, 0.5);
            animation: none;
        }

        .step-content {
            transition: all 0.3s ease;
        }

        .step-item:hover .step-content {
            transform: translateY(-5px);
        }

        .step-content h3 {
            color: #2b376a;
            margin-bottom: 15px;
            font-size: 1.4rem;
            font-weight: 700;
            transition: all 0.3s ease;
        }

        .step-item:hover .step-content h3 {
            color: #556799;
        }

        .step-content p {
            color: #556799;
            line-height: 1.7;
            font-size: 1.05rem;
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

            .situation-img {
                height: 250px;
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

            .situation-img {
                height: 200px;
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
            <h1 class="hero-title">Corporate Housing</h1>
            <p class="hero-subtitle">Luxury Corporate Housing for Your Short and Long-Term Stays</p>
        </div>
    </div>
</section>

<!-- What is Corporate Housing Section -->
<section class="what-is-section" id="what-is">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">Premium Corporate Accommodations</h2>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="content-box">
                    <p>Experience the perfect blend of comfort and convenience with our luxury corporate housing solutions. Whether you're relocating for work, on temporary assignment, or need flexible accommodations for your team, we provide fully furnished homes and apartments that feel like home from day one.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Section -->
<section class="why-choose-section" id="why-choose">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">Why Choose Streamlined Stay Solutions</h2>
                <p class="subtitle">For Corporate Housing</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 col-lg-4 feature-item">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <div class="feature-icon"><i class="fas fa-couch"></i></div>
                        <h3>Fully Furnished Homes & Apartments</h3>
                    </div>
                    <div class="flip-card-back">
                        <p>Move-in ready accommodations with all the essentials for comfortable living</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 feature-item">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <div class="feature-icon"><i class="fas fa-calendar-alt"></i></div>
                        <h3>Flexible Leasing Options</h3>
                    </div>
                    <div class="flip-card-back">
                        <p>Short-term, mid-term, and long-term stays tailored to your schedule</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 feature-item">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <div class="feature-icon"><i class="fas fa-plug"></i></div>
                        <h3>Utilities Included</h3>
                    </div>
                    <div class="flip-card-back">
                        <p>All utilities, Wi-Fi, and essential services covered for hassle-free living</p>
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
                        <p>Near workplaces, hospitals, and government facilities for maximum convenience</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 feature-item">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <div class="feature-icon"><i class="fas fa-headset"></i></div>
                        <h3>24/7 Customer Service</h3>
                    </div>
                    <div class="flip-card-back">
                        <p>Round-the-clock support to ensure your stay is seamless and comfortable</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Corporate Housing Situations Section -->
<section class="situations-section" id="situations">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">Corporate Housing for Every Situation</h2>
                <p class="section-subtitle">Tailored Solutions for Your Unique Needs</p>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6">
                <div class="situation-card">
                    <img src="https://streamlinedstays.com/wp-content/uploads/2025/07/1310-S-Pima-11-11-1024x682.webp" alt="Short-Term & Mid-Term Stays" class="situation-img">
                    <div class="situation-content">
                        <h3>Short-Term & Mid-Term Stays</h3>
                        <p>Whether you're planning a brief escape or a longer stay, we offer flexible accommodation options for short-term and mid-term needs. Enjoy the comfort of fully-equipped spaces designed for relaxation and productivity, available for stays ranging from a few days to several months. Ideal for business travelers, remote workers, or those in transition, our properties provide a seamless, hassle-free experience with everything you need to feel right at home.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="situation-card">
                    <img src="https://streamlinedstays.com/wp-content/uploads/2025/07/1310-S-Pima-11-49-1024x682.webp" alt="Medical Professionals & Government Employees" class="situation-img">
                    <div class="situation-content">
                        <h3>Medical Professionals & Government Employees</h3>
                        <p>Designed specifically for medical professionals and government employees, our accommodations provide the perfect home base during assignments, training programs, or temporary relocations. Located near major hospitals, medical centers, and government facilities, our properties offer the convenience and comfort you need to focus on your important work. With flexible terms and all-inclusive amenities, we make your transition smooth and stress-free.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="situation-card">
                    <img src="https://streamlinedstays.com/wp-content/uploads/2024/09/1310-S-Pima-11-12-1024x682.webp" alt="Insurance Relocation" class="situation-img">
                    <div class="situation-content">
                        <h3>Insurance Relocation</h3>
                        <p>Designed for individuals and families navigating insurance relocations, our accommodations provide a seamless transition with fully furnished, flexible-term rentals. Whether you're temporarily displaced due to home repairs or waiting for a permanent solution, our comfortable, well-located properties offer the ideal space to settle in without the stress. With all the essentials provided, you can focus on what matters most while we take care of the rest.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="situation-card">
                    <img src="https://streamlinedstays.com/wp-content/uploads/2024/09/5222-N-22nd-Dr-20-1024x682.webp" alt="Corporate Group Accommodations" class="situation-img">
                    <div class="situation-content">
                        <h3>Corporate Group Accommodations</h3>
                        <p>Perfect for corporate teams, project groups, or training sessions, our group accommodations offer spacious, professional environments where your team can work and relax. We provide multiple units in close proximity or larger properties that can house entire teams together. With dedicated workspace, meeting areas, and all the comforts of home, your team can maintain productivity while enjoying a comfortable living experience.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="how-it-works-section" id="how-it-works">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">How It Works</h2>
                <p class="section-subtitle">Simple Steps to Your Perfect Corporate Housing</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 col-lg-3 step-item">
                <div class="step-number">1</div>
                <div class="step-content">
                    <h3>Submit Your Housing Request</h3>
                    <p>Let us know your specific requirements, including location, budget, and stay duration. Simply fill out our request form or contact us directly with the details of your housing needs.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 step-item">
                <div class="step-number">2</div>
                <div class="step-content">
                    <h3>We Find the Perfect Options</h3>
                    <p>Our team will carefully review your request and curate a list of properties that match your preferences. Whether it's proximity to hospitals, government offices, or downtown, we'll find the ideal options for you.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 step-item">
                <div class="step-number">3</div>
                <div class="step-content">
                    <h3>Choose from Multiple Properties</h3>
                    <p>Once we've compiled your tailored options, you'll receive a selection of properties to choose from. Review the amenities, photos, and rates to pick the one that best suits your needs.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 step-item">
                <div class="step-number">4</div>
                <div class="step-content">
                    <h3>Move In and Enjoy</h3>
                    <p>Once you've made your selection, we handle all the logistics. Move into your fully furnished home and enjoy our 24/7 support throughout your stay.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Banner -->
<section class="cta-banner">
    <div class="container">
        <h2>Ready to Find Your Perfect Corporate Housing?</h2>
        <p>Let us help you discover the ideal accommodation that meets all your business and personal needs. Experience the Streamlined Stay Solutions difference today.</p>
        <a href="#contact" class="cta-btn">Contact Us Now</a>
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
        alert('Thank you for contacting us! We will respond to your corporate housing request as soon as possible.');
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

    // Add scroll animation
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

    // Observe all sections
    document.querySelectorAll('section').forEach(section => {
        section.style.opacity = '0';
        section.style.transform = 'translateY(20px)';
        section.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(section);
    });
</script>

</body>
</html>