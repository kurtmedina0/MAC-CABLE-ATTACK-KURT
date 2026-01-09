<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>USACE | Streamlined Stay Solutions</title>
    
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
                        url('images/bt.JPG') no-repeat center center/cover;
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

        /* About Section */
        .about-section {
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

        /* Key Points Section */
        .key-points-section {
            padding: 80px 0;
            background-color: #faf9f5;
        }

        .key-point-card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            margin-bottom: 30px;
            border-left: 6px solid #2b376a;
            height: 100%;
            animation: shimmer 4s ease-in-out infinite;
        }

        .key-point-card:nth-child(1) { animation-delay: 0s; }
        .key-point-card:nth-child(2) { animation-delay: 0.5s; }
        .key-point-card:nth-child(3) { animation-delay: 1s; }

        .key-point-card:hover {
            transform: translateY(-10px) scale(1.03);
            box-shadow: 0 20px 45px rgba(43, 55, 106, 0.2);
            border-left-width: 10px;
            animation: none;
        }

        .key-point-card h4 {
            color: #2b376a;
            font-weight: 700;
            margin-bottom: 20px;
            font-size: 1.5rem;
        }

        .key-point-card ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .key-point-card ul li {
            color: #556799;
            margin-bottom: 15px;
            padding-left: 30px;
            position: relative;
            line-height: 1.8;
            font-size: 1.05rem;
        }

        .key-point-card ul li:before {
            content: '\f00c';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            left: 0;
            color: #2b376a;
            font-size: 1rem;
        }

        /* Why Partner Section */
        .why-partner-section {
            padding: 80px 0;
            background-color: #fff;
        }

        .feature-item {
            perspective: 1000px;
            margin-bottom: 30px;
            animation: float 5s ease-in-out infinite;
        }

        .feature-item:nth-child(1) { animation-delay: 0s; }
        .feature-item:nth-child(2) { animation-delay: 0.5s; }
        .feature-item:nth-child(3) { animation-delay: 1s; }

        .flip-card-inner {
            position: relative;
            width: 100%;
            height: 250px;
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
            font-size: 3.5rem;
            color: #2b376a;
            margin-bottom: 20px;
            animation: pulse 2s ease-in-out infinite;
        }

        .flip-card-front h3 {
            font-size: 1.4rem;
            color: #2b376a;
            font-weight: 700;
            margin: 0;
        }

        .flip-card-back p {
            font-size: 1.1rem;
            line-height: 1.6;
            margin: 0;
        }

        /* How to Submit Section */
        .how-to-submit-section {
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

        /* FAQ Section */
        .faq-section {
            padding: 80px 0;
            background-color: #faf9f5;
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
            background-color: #fff;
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

        /* Footer */
        .footer {
            background-color: #2b376a;
            color: white;
            padding: 40px 0;
        }

        .footer-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 30px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            flex-wrap: wrap;
            gap: 20px;
        }

        .footer-brand h3 {
            font-size: 1.5rem;
            margin-bottom: 20px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .footer-contact p {
            margin-bottom: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .footer-contact p:hover {
            transform: translateX(5px);
            color: #93c5fd;
        }

        .footer-contact i {
            margin-right: 10px;
            width: 20px;
        }

        .footer-logos {
            display: flex;
            gap: 30px;
            align-items: center;
        }

        .footer-logos img {
            height: 60px;
            width: auto;
            transition: all 0.3s ease;
        }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 30px;
            flex-wrap: wrap;
            gap: 20px;
        }

        .footer-bottom p {
            margin: 0;
            font-size: 0.95rem;
        }

        .footer-social {
            display: flex;
            gap: 20px;
        }

        .footer-social a {
            color: white;
            font-size: 1.5rem;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .footer-social a:hover {
            color: #ffc107;
            transform: translateY(-5px) scale(1.2) rotate(360deg);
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

            .footer-top {
                flex-direction: column;
                text-align: center;
            }

            .footer-logos {
                justify-content: center;
            }

            .footer-bottom {
                flex-direction: column;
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

<!-- Navbar -->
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
            <h1 class="hero-title">USACE Housing Program</h1>
            <p class="hero-subtitle">Connecting property owners with government housing initiatives to provide safe accommodations for individuals and families in need.</p>
        </div>
    </div>
</section>

<!-- About the Program Section -->
<section class="about-section" id="about">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">About the Program</h2>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="content-box">
                    <p>The U.S. Army Corps of Engineers and other government agencies are looking for properties nationwide to support housing initiatives to provide safe and stable accommodations. These programs are designed to assist individuals and families in need by offering long-term housing solutions.</p>
                    <p style="margin-top: 30px;">Streamlined Stay Solutions is committed to facilitating the process by connecting property owners with government programs that require housing. We aim to make the submission and leasing process seamless while contributing to a meaningful cause.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Key Points Section -->
<section class="key-points-section" id="key-points">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">Key Points</h2>
                <p class="section-subtitle">Essential Information for Property Owners</p>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-4">
                <div class="key-point-card">
                    <h4>Eligibility and Scope</h4>
                    <ul>
                        <li>Properties must be located within a reasonable commute to designated affected areas (typically 30–60 minutes)</li>
                        <li>Must adhere to all local, state, and federal regulations</li>
                        <li>Properties considered include single-family homes, corporate apartments, and multi-family units</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="key-point-card">
                    <h4>Program Requirements</h4>
                    <ul>
                        <li>Properties must be leased exclusively for program participants</li>
                        <li>Waiver of credit screenings for tenants</li>
                        <li>Flexibility for modifications to support accessibility needs (if applicable)</li>
                        <li>Properties to be available for 12 months or longer, with potential extensions based on community needs</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="key-point-card">
                    <h4>Your Role as a Landlord</h4>
                    <ul>
                        <li>Set your rental rate (aligned with current market pricing or Fair Market Rent [FMR] guidelines)</li>
                        <li>Maintain the property, ensuring it is compliant with the program's standards</li>
                        <li>Provide standard appliances and safety features such as smoke and carbon monoxide detectors</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Partner Section -->
<section class="why-partner-section" id="why-partner">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">Why Partner with Us?</h2>
                <p class="section-subtitle">Benefits of Working with Streamlined Stay Solutions</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 step-item">
                <div class="step-number">1</div>
                <div class="step-content">
                    <h3>Gather Details</h3>
                    <p>Gather all relevant details, including photos, a floor plan, and compliance certifications (if available)</p>
                </div>
            </div>
            <div class="col-md-4 step-item">
                <div class="step-number">2</div>
                <div class="step-content">
                    <h3>Click Submission Link</h3>
                    <p>Click the submission link below to access the property submission form</p>
                </div>
            </div>
            <div class="col-md-4 step-item">
                <div class="step-number">3</div>
                <div class="step-content">
                    <h3>Submit Form</h3>
                    <p>Fill out the property submission form and attach the required documents</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Banner -->
<section class="cta-banner">
    <div class="container">
        <h2>Ready to Make a Difference?</h2>
        <p>Submit your property today and join us in providing safe, stable housing for families in need. Together, we can make a meaningful impact.</p>
        <a href="#contact" class="cta-btn">Submit Your Property</a>
    </div>
</section>

<!-- How to Submit Section -->
<section class="how-to-submit-section" id="how-to-submit">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">How to Submit Your Property</h2>
                <p class="section-subtitle">Submitting your property is simple</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 step-item">
                <div class="step-number">1</div>
                <div class="step-content">
                    <h3>Gather Details</h3>
                    <p>Gather all relevant details, including photos, a floor plan, and compliance certifications (if available)</p>
                </div>
            </div>
            <div class="col-md-4 step-item">
                <div class="step-number">2</div>
                <div class="step-content">
                    <h3>Click Submission Link</h3>
                    <p>Click the submission link below to access the property submission form</p>
                </div>
            </div>
            <div class="col-md-4 step-item">
                <div class="step-number">3</div>
                <div class="step-content">
                    <h3>Submit Form</h3>
                    <p>Fill out the property submission form and attach the required documents</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- FAQ Section -->
<section class="faq-section" id="faq">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">Frequently Asked Questions</h2>
                <p class="section-subtitle">Common Questions About the USACE Housing Program</p>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="faq-item">
                    <div class="faq-question">
                        <h4>Will my property be automatically accepted?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Submission does not guarantee selection. All properties are reviewed to ensure they meet the program's requirements.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>What types of properties are eligible?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Eligible properties include single-family homes, corporate apartments, and multi-family units. They must meet all local and federal standards.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>How long is the lease term?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Leases typically last 12 months with an option to extend, depending on program needs.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>Who is responsible for property maintenance?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>The property owner or manager is responsible for maintenance during the lease term.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>How is rent determined?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Rent will generally align with FMR or be negotiated based on market conditions.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>Can I use my own lease agreement?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>The program requires using a standard government lease, though landlords may provide input during negotiations.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>Are there any special requirements for tenants?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes, landlords must waive credit screenings and cannot discriminate against eligible participants.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>What safety and compliance standards must properties meet?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Properties must adhere to safety standards, accessibility needs, and be free from environmental hazards like asbestos or lead.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>Can I terminate the lease early?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Leases typically require prior notice (e.g., 90 days) for termination.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>How do I submit my property?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Use the submission link above to provide property details, photos, and any required documents.</p>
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
<footer class="footer">
    <div class="container">
        <div class="footer-top">
            <div class="footer-brand">
                <h3>STREAMLINED STAYS</h3>
                <div class="footer-contact">
                    <p><i class="fas fa-phone"></i>+(877) 873-2699</p>
                    <p><i class="fas fa-envelope"></i>housing@streamlinedstays.com</p>
                </div>
            </div>
            <div class="footer-logos">
                <img src="images/corporate_housing_providers_association_RGB.png" alt="CHPA Logo">
                <img src="images/209-2092966_transparent-sdvosb-logo-png-service-disabled-veteran-owned.png" alt="SDVOSB Logo">
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2025 Streamlined Stay Solutions. All Rights Reserved.</p>
            <div class="footer-social">
                <a href="#" target="_blank"><i class="fab fa-instagram"></i></a>
                <a href="#" target="_blank"><i class="fab fa-linkedin"></i></a>
            </div>
        </div>
    </div>
</footer>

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
        alert('Thank you for contacting us! We will respond to your inquiry about the USACE Housing Program as soon as possible.');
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
<script>
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar');
        if (window.scrollY > 50) {
            navbar.style.backgroundColor = '#2b376a';
        } else {
            navbar.style.backgroundColor = 'transparent';
        }
    });
</script>

</body>
</html> 