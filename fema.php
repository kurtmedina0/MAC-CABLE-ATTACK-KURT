<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Property | FEMA Direct Lease Program</title>
    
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
                        url('https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=1920') no-repeat center center/cover;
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

        /* Key Points Section */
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

        /* Important Notice */
        .important-notice-section {
            padding: 60px 0;
            background-color: #fff;
        }

        .important-notice {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            padding: 40px 50px;
            border-radius: 15px;
            border-left: 8px solid #f59e0b;
            box-shadow: 0 10px 30px rgba(245, 158, 11, 0.2);
            animation: pulse 4s ease-in-out infinite;
            transition: all 0.4s ease;
        }

        .important-notice:hover {
            animation: none;
            transform: scale(1.02);
            box-shadow: 0 15px 40px rgba(245, 158, 11, 0.3);
        }

        .important-notice p {
            color: #92400e;
            font-weight: 600;
            font-size: 1.2rem;
            margin: 0;
            display: flex;
            align-items: center;
            line-height: 1.8;
        }

        .important-notice i {
            font-size: 2rem;
            margin-right: 20px;
            color: #f59e0b;
            flex-shrink: 0;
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

        /* Contact/Submit Section */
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

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #2b376a;
            font-weight: 600;
            font-size: 1rem;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            transition: all 0.3s ease;
            font-family: "Montserrat", sans-serif;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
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

            .important-notice p {
                flex-direction: column;
                text-align: center;
            }

            .important-notice i {
                margin: 0 0 15px 0;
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
            <h1 class="hero-title">Federal Emergency Management Agency</h1>
            <p class="hero-subtitle">Partner with FEMA to provide temporary housing for families displaced by natural disasters</p>
        </div>
    </div>
</section>

<!-- About the Program Section -->
<section class="what-is-section" id="about">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">About the Program</h2>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="content-box">
                    <p style="margin-bottom: 25px;">The Federal Emergency Management Agency (FEMA) has launched the Direct Lease Program to provide safe, temporary housing for individuals and families displaced by Hurricanes Helene and Milton in North Carolina, Tennessee, and Florida.</p>
                    <p style="margin-bottom: 25px;">Streamlined Stay Solutions is partnering with FEMA to identify and secure properties that can serve as temporary homes for those affected by this disaster.</p>
                    <p style="margin-bottom: 25px;">By submitting your property, you can support those in need by providing reliable, long-term housing. This program seeks corporate apartments, vacation rentals, and second homes. FEMA will lease qualified properties for a minimum of 18 months, with the potential to extend based on community needs.</p>
                    <p>Our mission is to streamline the process for property owners and managers interested in partnering with FEMA. Together, we can create a safe haven for families as they rebuild their lives.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Key Points Section -->
<section class="why-choose-emergency" id="key-points">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">Key Points</h2>
                <p class="subtitle">What You Need to Know</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 col-lg-4 feature-item">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <div class="feature-icon"><i class="fas fa-map-marked-alt"></i></div>
                        <h3>Eligibility and Scope</h3>
                    </div>
                    <div class="flip-card-back">
                        <p>FEMA seeks properties within a 30 to 60-minute commute to affected counties in North Carolina, Tennessee, and Florida</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 feature-item">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <div class="feature-icon"><i class="fas fa-user-check"></i></div>
                        <h3>Your Role</h3>
                    </div>
                    <div class="flip-card-back">
                        <p>As the property owner/manager, you would maintain the property and set a rental rate based on your current pricing</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 feature-item">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <div class="feature-icon"><i class="fas fa-clipboard-list"></i></div>
                        <h3>FEMA's Requirements</h3>
                    </div>
                    <div class="flip-card-back">
                        <p>Properties must allow FEMA exclusive use for eligible applicants and waive any credit screening</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Important Notice Section -->
<section class="important-notice-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="important-notice">
                    <p><i class="fas fa-exclamation-triangle"></i> <strong>Important:</strong> Submitting your property does not guarantee it will be selected for FEMA's program. All properties will be carefully reviewed to meet FEMA's standards and requirements.</p>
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
                <p class="section-subtitle">Everything You Need to Know About the FEMA Direct Lease Program</p>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="faq-item">
                    <div class="faq-question">
                        <h4>Does submitting my property guarantee it will be selected?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>No, submitting your property does not guarantee that it will be selected for FEMA's Direct Lease Program. All properties will be reviewed by FEMA based on specific criteria and community needs.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>What types of properties is FEMA looking for?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>FEMA is looking for various property types, including corporate apartments, vacation rentals, second homes, and other units not typically available to the general public. Eligible properties must include independent living facilities (sleeping, cooking, and sanitation) and meet all local, state, and federal codes.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>How long will the lease term be?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Properties selected by FEMA will be leased for a minimum of 18 months, with the option to extend the lease term depending on ongoing needs in the community.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>Who is responsible for property maintenance?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Property owners are responsible for all building maintenance during the lease term. This includes ensuring that the property remains safe, functional, and in compliance with housing quality standards.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>How is the rental rate determined?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>While FEMA generally references HUD's Fair Market Rent (FMR) rates, we encourage property owners to submit their current rental rates.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>What are FEMA's lease terms and conditions?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>FEMA has specific terms and conditions that will be incorporated into any lease agreement. This includes clauses granting FEMA exclusive use of the property, flexibility in modifying or improving the property for accessibility, and an option to end the lease with a 30-day notice.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>Will tenants undergo credit screening?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>No, FEMA applicants will not be subject to credit screening. Selected properties will be leased directly to FEMA, and FEMA will manage tenant occupancy to provide housing for eligible disaster-affected applicants.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>What standards must properties meet?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Properties must meet all local, state, and federal codes, including accessibility standards as needed. Properties should also be in reasonable commuting distance to essential services like public transportation, schools, grocery stores, and emergency services.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>Can property owners terminate the lease early?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>The lease terms grant FEMA exclusive rights and the option to end the lease with a 30-day notice, but property owners are not granted the same early termination option. The minimum lease term is 18 months, with extensions possible.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h4>How do I submit my property?</h4>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>You can submit your property by filling out the form on this page, providing essential details about the property, rental rate, compliance information, and contact information. Once submitted, our team will review your property details and forward them to FEMA for consideration.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Banner -->
<section class="cta-banner">
    <div class="container">
        <h2>Ready to Make a Difference?</h2>
        <p>Submit your property today and help provide safe, comfortable housing for families in need. Together, we can support communities as they recover and rebuild.</p>
        <a href="#contact" class="cta-btn">Submit Your Property</a>
    </div>
</section>

<!-- Contact Section -->
<section class="contact-us" id="contact">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 contact-info">
                <h2>Submit Your Property</h2>
                <div class="contact-details">
                    <p><strong>Email:</strong> housing@streamlinedstays.com</p>
                    <p><strong>Phone:</strong> (877) 873-2699</p>
                    <p style="margin-top: 30px; font-size: 1rem; line-height: 1.8;">Have questions about the FEMA Direct Lease Program? Our team is here to help guide you through the submission process and answer any questions you may have about partnering with FEMA to provide housing for disaster-affected families.</p>
                </div>
            </div>
            <div class="col-lg-6 contact-form">
                <form class="corporate-form">
                    <div class="form-group">
                        <label for="propertyOwner">Property Owner/Manager Name *</label>
                        <input type="text" id="propertyOwner" name="propertyOwner" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input type="tel" id="phone" name="phone" required>
                    </div>
                    <div class="form-group">
                        <label for="propertyAddress">Property Address *</label>
                        <input type="text" id="propertyAddress" name="propertyAddress" required>
                    </div>
                    <div class="form-group">
                        <label for="propertyType">Property Type *</label>
                        <select id="propertyType" name="propertyType" required>
                            <option value="">Select Property Type</option>
                            <option value="apartment">Apartment</option>
                            <option value="house">House</option>
                            <option value="condo">Condo</option>
                            <option value="vacation-rental">Vacation Rental</option>
                            <option value="corporate-housing">Corporate Housing</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="bedrooms">Number of Bedrooms *</label>
                        <select id="bedrooms" name="bedrooms" required>
                            <option value="">Select Bedrooms</option>
                            <option value="1">1 Bedroom</option>
                            <option value="2">2 Bedrooms</option>
                            <option value="3">3 Bedrooms</option>
                            <option value="4">4 Bedrooms</option>
                            <option value="5+">5+ Bedrooms</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="bathrooms">Number of Bathrooms *</label>
                        <select id="bathrooms" name="bathrooms" required>
                            <option value="">Select Bathrooms</option>
                            <option value="1">1 Bathroom</option>
                            <option value="1.5">1.5 Bathrooms</option>
                            <option value="2">2 Bathrooms</option>
                            <option value="2.5">2.5 Bathrooms</option>
                            <option value="3">3 Bathrooms</option>
                            <option value="3+">3+ Bathrooms</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="rentalRate">Monthly Rental Rate *</label>
                        <input type="text" id="rentalRate" name="rentalRate" placeholder="$" required>
                    </div>
                    <div class="form-group">
                        <label for="availability">Availability Date *</label>
                        <input type="date" id="availability" name="availability" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Additional Information (amenities, special features, etc.)</label>
                        <textarea id="message" name="message" rows="4" placeholder="Please provide any additional details about your property..."></textarea>
                    </div>
                    <button type="submit" class="submit-btn">SUBMIT PROPERTY</button>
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
        alert('Thank you for submitting your property! Our team will review your submission and contact you soon regarding the FEMA Direct Lease Program.');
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