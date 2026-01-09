<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Business Travel | Streamlined Stay Solutions</title>
    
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

        /* What is Business Travel Section */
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
        .why-choose-emergency {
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

        /* Who We Serve Section */
        .who-we-serve-section {
            padding: 80px 0;
            background-color: #fff;
        }

        .serve-card {
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            margin-bottom: 25px;
            border-left: 6px solid #2b376a;
            height: 100%;
            animation: shimmer 4s ease-in-out infinite;
        }

        .serve-card:nth-child(1) { animation-delay: 0s; }
        .serve-card:nth-child(2) { animation-delay: 0.5s; }
        .serve-card:nth-child(3) { animation-delay: 1s; }
        .serve-card:nth-child(4) { animation-delay: 1.5s; }
        .serve-card:nth-child(5) { animation-delay: 2s; }
        .serve-card:nth-child(6) { animation-delay: 2.5s; }

        .serve-card:hover {
            transform: translateX(15px) scale(1.03);
            box-shadow: 0 20px 45px rgba(43, 55, 106, 0.2);
            border-left-width: 10px;
            animation: none;
        }

        .serve-card h4 {
            color: #2b376a;
            font-weight: 700;
            margin-bottom: 15px;
            font-size: 1.4rem;
            transition: all 0.3s ease;
        }

        .serve-card:hover h4 {
            transform: translateX(5px);
        }

        .serve-card h4 i {
            margin-right: 10px;
            color: #2b376a;
            transition: all 0.3s ease;
        }

        .serve-card:hover h4 i {
            transform: rotate(360deg) scale(1.2);
        }

        .serve-card p {
            color: #556799;
            margin: 0;
            line-height: 1.8;
            font-size: 1.05rem;
        }

        /* Features Section */
        .features-section {
            padding: 80px 0;
            background-color: #faf9f5;
        }

        .feature-list {
            list-style: none;
            padding: 0;
        }

        .feature-list li {
            background: white;
            padding: 25px 30px;
            margin-bottom: 20px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            animation: slideIn 0.6s ease-out backwards;
        }

        .feature-list li:nth-child(1) { animation-delay: 0.1s; }
        .feature-list li:nth-child(2) { animation-delay: 0.2s; }
        .feature-list li:nth-child(3) { animation-delay: 0.3s; }
        .feature-list li:nth-child(4) { animation-delay: 0.4s; }
        .feature-list li:nth-child(5) { animation-delay: 0.5s; }
        .feature-list li:nth-child(6) { animation-delay: 0.6s; }

        .feature-list li:hover {
            transform: translateX(20px) scale(1.03);
            box-shadow: 0 15px 35px rgba(43, 55, 106, 0.2);
            background: linear-gradient(135deg, #ffffff 0%, #f8f9ff 100%);
        }

        .feature-list li i {
            color: #2b376a;
            font-size: 1.8rem;
            margin-right: 20px;
            min-width: 40px;
            transition: all 0.3s ease;
        }

        .feature-list li:hover i {
            transform: rotate(360deg) scale(1.2);
        }

        .feature-list li span {
            color: #556799;
            font-size: 1.1rem;
            line-height: 1.6;
        }

        /* How It Works Section */
        .how-it-works-emergency {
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

        /* Testimonials Section */
        .testimonials-section {
            padding: 80px 0;
            background-color: #fff;
        }

        .testimonial-card {
            background: var(--light);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 25px;
            position: relative;
            transition: all 0.4s ease;
            height: 100%;
            animation: pulse 5s ease-in-out infinite;
        }

        .testimonial-card:nth-child(1) { animation-delay: 0s; }
        .testimonial-card:nth-child(2) { animation-delay: 0.5s; }
        .testimonial-card:nth-child(3) { animation-delay: 1s; }

        .testimonial-card:hover {
            transform: translateY(-15px) rotate(1deg);
            box-shadow: 0 25px 50px rgba(43, 55, 106, 0.25);
            animation: none;
        }

        .testimonial-card::before {
            content: '\f10d';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            top: 30px;
            left: 30px;
            font-size: 3rem;
            color: #2b376a;
            opacity: 0.15;
            transition: all 0.3s ease;
        }

        .testimonial-card:hover::before {
            opacity: 0.25;
            transform: scale(1.2) rotate(10deg);
        }

        .testimonial-card p {
            color: #556799;
            font-style: italic;
            line-height: 1.9;
            margin: 0;
            padding-left: 30px;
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

        /* FAQ Section */
        .faq-section {
            padding: 80px 0;
            background-color: #fff;
        }

        .faq-item {
            background: var(--light);
            margin-bottom: 15px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08);
            transition: all 0.4s ease;
        }

        .faq-item:hover {
            box-shadow: 0 10px 30px rgba(43, 55, 106, 0.15);
            transform: translateX(5px);
        }

        .faq-question {
            padding: 25px 30px;
            background: white;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
        }

        .faq-question:hover {
            background: #f5f5f5;
        }

        .faq-question h4 {
            color: #2b376a;
            margin: 0;
            font-size: 1.15rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .faq-question:hover h4 {
            transform: translateX(5px);
        }

        .faq-question i {
            color: #2b376a;
            font-size: 1.3rem;
            transition: transform 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        .faq-item.active .faq-question i {
            transform: rotate(180deg);
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.5s cubic-bezier(0.4, 0, 0.2, 1), padding 0.5s ease;
            padding: 0 30px;
            background: white;
        }

        .faq-item.active .faq-answer {
            max-height: 600px;
            padding: 25px 30px;
        }

        .faq-answer p {
            color: #556799;
            line-height: 1.8;
            margin: 0;
            font-size: 1.05rem;
        }

        .faq-answer ul {
            color: #556799;
            line-height: 1.8;
            margin: 10px 0 0 20px;
            font-size: 1.05rem;
        }

        /* Contact Section */
        .contact-us {
            padding: 80px 0;
            background-color: #faf9f5;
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
            <h1 class="hero-title">Business Travel</h1>
            <p class="hero-subtitle">Providing tailored accommodations that combine comfort, convenience, and productivity for professionals on the move.</p>
        </div>
    </div>
</section>

<!-- What is Business Travel Section -->
<section class="what-is-section" id="what-is">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">What is Business Travel Accommodation?</h2>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="content-box">
                    <p>Business travel requires more than just a place to stay—it demands an environment where professionals can thrive. Our business travel accommodations are designed to meet the unique needs of corporate travelers, offering comfort, connectivity, and convenience for trips of any length.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="why-choose-emergency" id="why-choose">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">The Ideal Solution for Business Travelers</h2>
                <p class="subtitle">Why Choose Streamlined Stay Solutions for Corporate Housing</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 col-lg-4 feature-item">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <div class="feature-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <h3>Strategic Locations</h3>
                    </div>
                    <div class="flip-card-back">
                        <p>Close to business hubs, conference centers, and transportation</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 feature-item">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <div class="feature-icon"><i class="fas fa-laptop-house"></i></div>
                        <h3>Work-Friendly Spaces</h3>
                    </div>
                    <div class="flip-card-back">
                        <p>Accommodations equipped with high-speed internet and ergonomic workspaces</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 feature-item">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <div class="feature-icon"><i class="fas fa-home"></i></div>
                        <h3>All-Inclusive Comfort</h3>
                    </div>
                    <div class="flip-card-back">
                        <p>Fully furnished homes with utilities, Wi-Fi, and amenities included</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 feature-item">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <div class="feature-icon"><i class="fas fa-calendar-alt"></i></div>
                        <h3>Flexible Stays</h3>
                    </div>
                    <div class="flip-card-back">
                        <p>Suitable for short-term trips or extended assignments</p>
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
                        <p>A dedicated team to ensure a hassle-free experience</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Who We Serve Section -->
<section class="who-we-serve-section" id="who-we-serve">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">Who We Serve</h2>
                <p class="section-subtitle">Tailored for Every Business Traveler</p>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6">
                <div class="serve-card">
                    <h4><i class="fas fa-briefcase"></i> Executives</h4>
                    <p>Upscale accommodations with premium amenities</p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="serve-card">
                    <h4><i class="fas fa-handshake"></i> Sales Professionals</h4>
                    <p>Convenient lodging near client locations or conference venues</p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="serve-card">
                    <h4><i class="fas fa-users"></i> Project Teams</h4>
                    <p>Group-friendly housing options for extended assignments</p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="serve-card">
                    <h4><i class="fas fa-laptop"></i> Remote Workers</h4>
                    <p>Quiet, private spaces to maintain productivity</p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="serve-card">
                    <h4><i class="fas fa-user-tie"></i> Consultants & Contractors</h4>
                    <p>Flexible solutions for varying project durations</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section" id="features">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">Features of Our Business Travel Accommodations</h2>
                <p class="section-subtitle">What Sets Our Accommodations Apart</p>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <ul class="feature-list">
                    <li>
                        <i class="fas fa-couch"></i>
                        <span>Fully furnished living spaces with modern decor</span>
                    </li>
                    <li>
                        <i class="fas fa-wifi"></i>
                        <span>High-speed internet and smart TVs</span>
                    </li>
                    <li>
                        <i class="fas fa-chair"></i>
                        <span>Ergonomic workstations and quiet areas for focus</span>
                    </li>
                    <li>
                        <i class="fas fa-building"></i>
                        <span>Proximity to business districts and key facilities</span>
                    </li>
                    <li>
                        <i class="fas fa-clock"></i>
                        <span>Flexible check-in/check-out options</span>
                    </li>
                    <li>
                        <i class="fas fa-concierge-bell"></i>
                        <span>Optional add-ons like housekeeping and transportation</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="how-it-works-emergency" id="how-it-works">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">How it Works</h2>
                <p class="section-subtitle">Streamlined Booking Process</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 col-lg-3 step-item">
                <div class="step-number">1</div>
                <div class="step-content">
                    <h3>Request a Stay</h3>
                    <p>Share your travel needs, including location, duration, and preferences</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 step-item">
                <div class="step-number">2</div>
                <div class="step-content">
                    <h3>Customized Options</h3>
                    <p>Receive tailored accommodation options that match your criteria</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 step-item">
                <div class="step-number">3</div>
                <div class="step-content">
                    <h3>Booking Confirmation</h3>
                    <p>Secure your lodging with ease</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 step-item">
                <div class="step-number">4</div>
                <div class="step-content">
                    <h3>Stay & Thrive</h3>
                    <p>Enjoy a productive and comfortable trip with ongoing support from our team</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials-section" id="testimonials">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">Testimonials</h2>
                <p class="section-subtitle">What Our Business Travelers Are Saying</p>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-4">
                <div class="testimonial-card">
                    <p>"Streamlined Stay Solutions made our corporate relocation seamless. The accommodations were perfect for our team's extended project, and the 24/7 support was invaluable."</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="testimonial-card">
                    <p>"As a consultant who travels frequently, I appreciate the work-friendly spaces and strategic locations. It's like having a home office wherever I go."</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="testimonial-card">
                    <p>"The flexibility and quality of accommodations exceeded our expectations. Perfect for our sales team's quarterly meetings across different cities."</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Banner -->
<section class="cta-banner">
    <div class="container">
        <h2>Your Next Business Stay Starts Here</h2>
        <p>Experience comfort, convenience, and productivity on your next business trip. Let Streamlined Stay Solutions handle your accommodation needs.</p>
        <a href="#contact" class="cta-btn">Contact Us Now</a>
    </div>
</section>

<!-- FAQ Section -->
<section class="faq-section" id="faq">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">Frequently Asked Questions</h2>
                <p class="section-subtitle">About Business Travel Accommodations</p>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="faq-item">
                    <div class="faq-question">
                        <h4>What is business travel accommodation?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Business travel accommodations are tailored housing solutions for professionals traveling for work. Our properties are designed to provide comfort, convenience, and productivity for stays of any duration.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>What is included in your business travel accommodations?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Our properties are fully furnished and include:</p>
                        <ul>
                            <li>High-speed Wi-Fi</li>
                            <li>Ergonomic workspaces</li>
                            <li>Fully equipped kitchens</li>
                            <li>Utilities (electricity, water, etc.)</li>
                            <li>Smart TVs and entertainment options</li>
                            <li>Comfortable living and sleeping areas</li>
                        </ul>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>Where are your business travel properties located?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Our properties are strategically located near business districts, corporate offices, transportation hubs, and other key locations across the United States. Let us know your preferred location, and we'll provide options.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>Can you accommodate short-term and long-term stays?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes. Whether you need housing for a few nights or several months, we offer flexible terms to suit your business travel needs.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>Are your properties suitable for remote work?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Absolutely. Many of our accommodations feature dedicated workspaces with ergonomic seating, ample lighting, and high-speed internet to ensure a productive remote work experience.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>Can you handle bookings for entire teams or groups?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes, we specialize in providing accommodations for corporate teams, project groups, or multiple professionals traveling together. We can coordinate housing solutions tailored to your group's needs.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>Do you offer pet-friendly accommodations?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes. If you or your team members are traveling with pets, we have pet-friendly options available. Please let us know your requirements during the booking process.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>Can you provide additional services like housekeeping or transportation?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes, we offer optional add-ons such as housekeeping, transportation arrangements, and other concierge-style services to enhance your stay.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>How does billing work for business travel accommodations?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>We offer flexible billing options, including direct billing to your company and consolidated invoices for team bookings. Let us know your preferences, and we'll make the process seamless.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>How do I book business travel accommodations?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Booking is simple! Contact us with your travel dates, location preferences, and any special requirements. Our team will provide tailored options and assist you throughout the booking process.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>What happens if my travel plans change?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>We understand that plans can shift. We offer flexible cancellation and rescheduling policies, subject to availability. Contact us as soon as possible, and we'll work with you to make adjustments.</p>
                    </div>
                </div>
            </div>
        </div>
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
    // FAQ Accordion
    document.querySelectorAll('.faq-question').forEach(question => {
        question.addEventListener('click', () => {
            const faqItem = question.parentElement;
            const isActive = faqItem.classList.contains('active');
            
            document.querySelectorAll('.faq-item').forEach(item => {
                item.classList.remove('active');
            });
            
            if (!isActive) {
                faqItem.classList.add('active');
            }
        });
    });

    // Form submission
    document.querySelector('.corporate-form').addEventListener('submit', (e) => {
        e.preventDefault();
        alert('Thank you for contacting us! We will respond to your business travel accommodation request as soon as possible.');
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
</script>

</body>
</html>