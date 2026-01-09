<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insurance Relocation | Streamlined Stay Solutions</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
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

        /* How We Help Section */
        .how-we-help-section {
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

        /* Why Choose Us Section */
        .why-choose-section {
            padding: 80px 0;
            background-color: #faf9f5;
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

        /* Testimonials Section */
        .testimonials-section {
            padding: 80px 0;
            background-color: #faf9f5;
        }

        .testimonial-card {
            background: white;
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

        /* Property Listing CTA Section */
        .property-cta-section {
            padding: 80px 0;
            background-color: #fff;
        }

        .property-cta-box {
            background: linear-gradient(135deg, #f8f9ff 0%, #ffffff 100%);
            padding: 50px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: center;
            border: 3px solid #2b376a;
            transition: all 0.4s ease;
            animation: pulse 4s ease-in-out infinite;
        }

        .property-cta-box:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(43, 55, 106, 0.2);
            animation: none;
        }

        .property-cta-box h3 {
            color: #2b376a;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .property-cta-box p {
            color: #556799;
            font-size: 1.15rem;
            line-height: 1.8;
            margin-bottom: 30px;
        }

        .property-cta-btn {
            background: #2b376a;
            color: white;
            padding: 15px 40px;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 700;
            display: inline-block;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 5px 15px rgba(43, 55, 106, 0.3);
        }

        .property-cta-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 10px 25px rgba(43, 55, 106, 0.5);
            background: #556799;
            color: white;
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
            <h1 class="hero-title">Insurance Relocation Housing Solutions</h1>
            <p class="hero-subtitle">Premium temporary housing for individuals and families displaced by unforeseen circumstances.</p>
        </div>
    </div>
</section>

<!-- How We Help Section -->
<section class="how-we-help-section" id="how-we-help">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">How We Help</h2>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="content-box">
                    <p>Streamlined Stay Solutions offers premium temporary housing solutions for individuals and families displaced due to natural disasters, fires, floods, and other unforeseen circumstances. We understand the urgency and stress involved, which is why we specialize in providing seamless transitions into fully furnished homes.</p>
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
                <h2 class="section-title">Why Choose Us for Insurance Relocation?</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 col-lg-4 feature-item">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <div class="feature-icon"><i class="fas fa-couch"></i></div>
                        <h3>Fully Furnished Properties</h3>
                    </div>
                    <div class="flip-card-back">
                        <p>All of our homes and apartments come fully equipped with everything your clients need – furniture, kitchenware, linens, and more</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 feature-item">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <div class="feature-icon"><i class="fas fa-bolt"></i></div>
                        <h3>Fast Placement, Immediate Availability</h3>
                    </div>
                    <div class="flip-card-back">
                        <p>We know time is critical. Our team works swiftly to secure housing within 24 to 48 hours of the request</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 feature-item">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <div class="feature-icon"><i class="fas fa-calendar-alt"></i></div>
                        <h3>Flexible Lease Terms</h3>
                    </div>
                    <div class="flip-card-back">
                        <p>Whether your clients need a place for a few weeks or several months, we offer flexible terms to meet their situation</p>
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
                        <p>We provide homes in safe, well-located areas near schools, work, and medical facilities, ensuring minimal disruption to daily life</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 feature-item">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <div class="feature-icon"><i class="fas fa-lightbulb"></i></div>
                        <h3>Utilities & Amenities Included</h3>
                    </div>
                    <div class="flip-card-back">
                        <p>All properties include utilities such as Wi-Fi, water, electricity, and gas. Many also offer extra amenities like gyms, pools, and laundry services</p>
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
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 col-lg-3 step-item">
                <div class="step-number">1</div>
                <div class="step-content">
                    <h3>Submit Your Client's Needs</h3>
                    <p>Share your client's specific requirements, including location, family size, and special needs. We accept requests directly from insurance adjusters, relocation coordinators, or families themselves</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 step-item">
                <div class="step-number">2</div>
                <div class="step-content">
                    <h3>Tailored Property Options</h3>
                    <p>We handpick multiple housing options that fit your client's needs. Each property comes with detailed information and images to ensure they make an informed decision</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 step-item">
                <div class="step-number">3</div>
                <div class="step-content">
                    <h3>Move-In Ready in 24-48 Hours</h3>
                    <p>Once the client chooses their property, we handle the rest. Our homes are ready for immediate move-in, ensuring a smooth transition during this difficult time</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 step-item">
                <div class="step-number">4</div>
                <div class="step-content">
                    <h3>24/7 Support Throughout the Stay</h3>
                    <p>From check-in to move-out, our dedicated customer service team is available around the clock to assist with any needs or concerns</p>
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
            </div>
        </div>
        <div class="row">
            <div class="col-lg-4">
                <div class="serve-card">
                    <h4><i class="fas fa-shield-alt"></i> Insurance Companies & Adjusters</h4>
                    <p>We work closely with insurance adjusters and agents to ensure fast, reliable housing placements for policyholders</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="serve-card">
                    <h4><i class="fas fa-home"></i> Families Displaced by Natural Disasters</h4>
                    <p>Whether it's a wildfire, hurricane, or flood, we provide safe, comfortable housing for families needing temporary relocation</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="serve-card">
                    <h4><i class="fas fa-building"></i> Corporate Insurance Relocation</h4>
                    <p>Businesses affected by property damage or disasters can rely on us to house their displaced employees and contractors</p>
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
                <p class="section-subtitle">What Our Clients Are Saying</p>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-4">
                <div class="testimonial-card">
                    <p>"Streamlined Stay Solutions made a stressful situation so much easier. After our home flooded, they found us a beautiful, fully furnished place within 48 hours. We are so grateful for their quick response and attention to detail."</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="testimonial-card">
                    <p>"As an insurance adjuster, I've worked with many temporary housing providers, but Streamlined Stay Solutions stands out. They are professional, responsive, and always go the extra mile for our policyholders."</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="testimonial-card">
                    <p>"The team at Streamlined Stay Solutions truly understands what families need during a crisis. The home they provided was comfortable, clean, and had everything we needed. Their support throughout our stay was exceptional."</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Banner -->
<section class="cta-banner">
    <div class="container">
        <h2>Ready to Provide Your Clients with Quality Housing?</h2>
        <p>Let us help you deliver fast, reliable temporary housing solutions during their time of need.</p>
        <a href="#contact" class="cta-btn">Contact Us Today</a>
    </div>
</section>

<!-- Property Listing CTA Section -->
<section class="property-cta-section" id="list-property">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">List Your Properties with Ease</h2>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="property-cta-box">
                    <h3><i class="fas fa-building" style="margin-right: 15px;"></i>Property Owners Welcome</h3>
                    <p>Ready to connect with tenants? Simply fill out the form with the details of your available accommodations, and we'll help match you with the right renters. Whether you're listing one property or several, we make it simple for you to reach potential tenants quickly and efficiently.</p>
                    <a href="#contact" class="property-cta-btn">Get Started Now</a>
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


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Supabase -->
<script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>

<script>
    // Initialize Supabase
    const supabase = window.supabase.createClient(
        'https://mivbvyexbmrylhaikbbn.supabase.co',
        'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im1pdmJ2eWV4Ym1yeWxoYWlrYmJuIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjMzMzUxMTQsImV4cCI6MjA3ODkxMTExNH0.KVw9iwwdweXp1XoFeH1JYBkPeKEdDsYTcHMGS-d-nrE'
    );

    // Form submission
    document.querySelector('.corporate-form').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // Show loading state
        const submitBtn = this.querySelector('.submit-btn');
        const originalText = submitBtn.textContent;
        submitBtn.textContent = 'SENDING...';
        submitBtn.disabled = true;
        
        // Get form data
        const data = {
            name: document.getElementById('name').value,
            phone: document.getElementById('phone').value,
            email: document.getElementById('email').value,
            message: document.getElementById('message').value,
            page_source: 'insurance-relocation'
        };
        
        // Send to Supabase
        const { data: result, error } = await supabase
            .from('contact_submissions')
            .insert([data]);
        
        if (error) {
            console.error('Error:', error);
            alert('Error submitting form: ' + error.message);
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
        } else {
            alert('Thank you for contacting us! We will respond to your insurance relocation request as soon as possible.');
            this.reset();
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
        }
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

<!-- Footer -->
<?php include 'footer.php';?>

</body>
</html>