<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Government Lodging | Streamlined Stay Solutions</title>
    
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

        /* What is Government Lodging Section */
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
        .why-choose-government {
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
        .feature-list li:nth-child(7) { animation-delay: 0.7s; }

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

        /* Past Performance Section */
        .past-performance-section {
            padding: 80px 0;
            background-color: #fff;
        }

        .performance-item {
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            animation: slideIn 0.6s ease-out backwards;
        }

        .performance-item:nth-child(1) { animation-delay: 0.2s; }
        .performance-item:nth-child(2) { animation-delay: 0.4s; }
        .performance-item:nth-child(3) { animation-delay: 0.6s; }
        .performance-item:nth-child(4) { animation-delay: 0.8s; }
        .performance-item:nth-child(5) { animation-delay: 1s; }
        .performance-item:nth-child(6) { animation-delay: 1.2s; }

        .performance-item:hover {
            transform: translateX(-20px) scale(1.03);
            box-shadow: 0 20px 45px rgba(43, 55, 106, 0.2);
        }

        .performance-item i {
            font-size: 3rem;
            color: #2b376a;
            margin-right: 25px;
            min-width: 60px;
            transition: all 0.4s ease;
        }

        .performance-item:hover i {
            transform: scale(1.3) rotate(360deg);
            color: #556799;
        }

        .performance-item p {
            color: #556799;
            margin: 0;
            font-size: 1.15rem;
            line-height: 1.7;
        }

        /* How It Works Section */
        .how-it-works-government {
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
            <h1 class="hero-title">Government Lodging</h1>
            <p class="hero-subtitle">Trusted lodging solutions for government needs - secure, compliant, and tailored for federal, state, and local agencies.</p>
        </div>
    </div>
</section>

<!-- What is Government Lodging Section -->
<section class="what-is-section" id="what-is">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">What is Government Lodging?</h2>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="content-box">
                    <p>Government lodging is designed to meet the unique needs of federal, state, and local agencies. From short-term assignments to extended deployments, our accommodations provide secure, comfortable, and compliant housing solutions tailored to the needs of government personnel.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="why-choose-government" id="why-choose">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">Why Choose Streamlined Stay Solutions?</h2>
                <p class="subtitle">The Trusted Partner for Government Agencies</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 col-lg-4 feature-item">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <div class="feature-icon"><i class="fas fa-check-circle"></i></div>
                        <h3>Compliance</h3>
                    </div>
                    <div class="flip-card-back">
                        <p>Properties meet all government standards, including ADA and NFPA 101 Life Safety Code compliance</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 feature-item">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <div class="feature-icon"><i class="fas fa-file-invoice-dollar"></i></div>
                        <h3>Tax-Exempt Lodging</h3>
                    </div>
                    <div class="flip-card-back">
                        <p>Accommodations are tax-exempt for government use</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 feature-item">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <div class="feature-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <h3>Proximity</h3>
                    </div>
                    <div class="flip-card-back">
                        <p>Conveniently located near government offices, facilities, and transportation hubs</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 feature-item">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <div class="feature-icon"><i class="fas fa-calendar-alt"></i></div>
                        <h3>Flexible Terms</h3>
                    </div>
                    <div class="flip-card-back">
                        <p>Accommodates short-term and long-term stays</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 feature-item">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <div class="feature-icon"><i class="fas fa-headset"></i></div>
                        <h3>Exceptional Support</h3>
                    </div>
                    <div class="flip-card-back">
                        <p>24/7 service for both agencies and personnel</p>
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
                <p class="section-subtitle">Tailored for All Levels of Government</p>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6">
                <div class="serve-card">
                    <h4><i class="fas fa-landmark"></i> Federal Agencies</h4>
                    <p>Housing for traveling personnel and special assignments</p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="serve-card">
                    <h4><i class="fas fa-building"></i> State & Local Governments</h4>
                    <p>Accommodations for employees on official business</p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="serve-card">
                    <h4><i class="fas fa-flag-usa"></i> Military & Veterans Affairs</h4>
                    <p>Comfortable stays for active-duty members, veterans, and contractors</p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="serve-card">
                    <h4><i class="fas fa-user-shield"></i> Emergency Response Teams</h4>
                    <p>Rapid, reliable lodging during disaster recovery efforts</p>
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
                <h2 class="section-title">Features of Our Government Lodging</h2>
                <p class="section-subtitle">Secure and Compliant Accommodations</p>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <ul class="feature-list">
                    <li>
                        <i class="fas fa-wheelchair"></i>
                        <span>ADA-compliant facilities</span>
                    </li>
                    <li>
                        <i class="fas fa-fire-extinguisher"></i>
                        <span>NFPA 101 Life Safety Code adherence</span>
                    </li>
                    <li>
                        <i class="fas fa-map-marked-alt"></i>
                        <span>Proximity to government facilities and amenities</span>
                    </li>
                    <li>
                        <i class="fas fa-couch"></i>
                        <span>Fully furnished and equipped accommodations</span>
                    </li>
                    <li>
                        <i class="fas fa-clock"></i>
                        <span>Flexible check-in/check-out schedules</span>
                    </li>
                    <li>
                        <i class="fas fa-file-invoice"></i>
                        <span>Reporting capabilities for agencies, including daily rosters and invoicing via WAWF</span>
                    </li>
                    <li>
                        <i class="fas fa-shuttle-van"></i>
                        <span>Dedicated shuttle services (optional)</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Past Performance Section -->
<section class="past-performance-section" id="past-performance">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">Proven Experience in Government Services</h2>
                <p class="section-subtitle">Past Performance - Experience You Can Count On</p>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="performance-item">
                    <i class="fas fa-hospital"></i>
                    <p>Providing compliant lodging for VA personnel</p>
                </div>
                <div class="performance-item">
                    <i class="fas fa-users-cog"></i>
                    <p>Housing for emergency response teams during disaster recovery efforts</p>
                </div>
                <div class="performance-item">
                    <i class="fas fa-building"></i>
                    <p>Long-term accommodations for federal agency staff</p>
                </div>
                <div class="performance-item">
                    <i class="fas fa-tree"></i>
                    <p>Responsible for preserving and maintaining national parks, historic sites, and cultural landmarks across the United States</p>
                </div>
                <div class="performance-item">
                    <i class="fas fa-cloud-sun"></i>
                    <p>Focuses on studying oceanic and atmospheric conditions, forecasting weather, and protecting marine ecosystems</p>
                </div>
                <div class="performance-item">
                    <i class="fas fa-tractor"></i>
                    <p>Oversees food safety, agriculture, and rural development programs to support farmers and ensure a stable food supply</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="how-it-works-government" id="how-it-works">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">How It Works</h2>
                <p class="section-subtitle">Seamless Government Lodging Process</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 col-lg-3 step-item">
                <div class="step-number">1</div>
                <div class="step-content">
                    <h3>Assessment</h3>
                    <p>Share the agency's lodging requirements and location preferences</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 step-item">
                <div class="step-number">2</div>
                <div class="step-content">
                    <h3>Proposal</h3>
                    <p>Receive a tailored proposal with compliant lodging options</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 step-item">
                <div class="step-number">3</div>
                <div class="step-content">
                    <h3>Approval</h3>
                    <p>Streamlined process for agency approvals and coordination</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 step-item">
                <div class="step-number">4</div>
                <div class="step-content">
                    <h3>Stay</h3>
                    <p>Personnel enjoy a secure, well-equipped accommodation with 24/7 support</p>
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
                <p class="section-subtitle">What Agencies Are Saying</p>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-4">
                <div class="testimonial-card">
                    <p>"Streamlined Stay Solutions provided excellent accommodations for our team during a critical assignment. Their attention to compliance and detail made our deployment seamless."</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="testimonial-card">
                    <p>"Working with Streamlined Stays has been a game-changer for our agency. Their properties are always compliant, comfortable, and conveniently located near our facilities."</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="testimonial-card">
                    <p>"The professionalism and responsiveness of Streamlined Stay Solutions is unmatched. They understand government requirements and consistently deliver quality housing solutions."</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Banner -->
<section class="cta-banner">
    <div class="container">
        <h2>Ready to Partner with Streamlined Stay Solutions?</h2>
        <p>Let us provide secure, compliant, and comfortable lodging solutions for your government personnel. Contact us today to discuss your agency's needs.</p>
        <a href="#contact" class="cta-btn">Contact Us Now</a>
    </div>
</section>

<!-- FAQ Section -->
<section class="faq-section" id="faq">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">Frequently Asked Questions</h2>
                <p class="section-subtitle">About Government Lodging</p>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="faq-item">
                    <div class="faq-question">
                        <h4>What is government lodging?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Government lodging provides secure, compliant, and comfortable accommodations tailored to the needs of federal, state, and local government agencies, as well as their personnel. This includes lodging for official travel, training, and deployments.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>Are your properties compliant with government regulations?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes, all our properties meet government standards, including ADA compliance and NFPA 101 Life Safety Code requirements. We ensure that our accommodations are fully compliant with federal, state, and local regulations.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>Do you provide tax-exempt accommodations?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Absolutely. Our properties are designated as tax-exempt for government use, ensuring compliance with budgetary requirements and regulations.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>Where are your government lodging facilities located?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>We have properties nationwide, strategically located near government offices, military installations, and transportation hubs. We work with agencies to find accommodations in their preferred locations.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>Can you accommodate large groups or teams?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes, we specialize in providing lodging solutions for groups of any size, including individual government personnel, teams, or entire departments. We can also coordinate multiple properties if needed.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>How quickly can you provide accommodations?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>We understand the time-sensitive nature of government travel. In many cases, we can secure housing within 12-24 hours, depending on the location and requirements.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>Do you provide amenities like internet access and workspaces?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes, all our properties include high-speed internet, dedicated workspaces, and modern amenities to support the productivity and comfort of government personnel.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>Can your properties be customized for special requirements?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Absolutely. We can accommodate special needs, including ADA-compliant facilities, pet-friendly options, proximity to specific locations, and other custom requirements based on agency needs.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>How does invoicing work for government lodging?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>We provide comprehensive reporting capabilities, including daily rosters and streamlined invoicing through WAWF (Wide Area Workflow) and other government-approved systems. Our billing process is designed to meet federal, state, and local requirements.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>What is your experience with government contracts?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>We have extensive experience working with federal, state, and local agencies, including VA personnel, FEMA, military branches, and other government organizations. Our team understands government procurement processes and compliance requirements.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>How do I request government lodging?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Contact us with your agency's requirements, including location, duration, number of personnel, and any special needs. Our team will provide a tailored proposal with compliant lodging options and guide you through the approval process.</p>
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
                    <p><strong>Email:</strong> info@streamlinedstays.com</p>
                    <p><strong>Phone:</strong> (877) 873-2699</p>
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
        alert('Thank you for contacting us! We will respond to your government lodging request as soon as possible.');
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