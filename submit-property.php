<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Property | Streamlined Stay Solutions</title>
    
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
                transform: scale(1.05);a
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
                        url('images/ir.JPG') no-repeat center center/cover;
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

        /* Info Section */
        .info-section {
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

        /* Benefits Section */
        .benefits-section {
            padding: 80px 0;
            background-color: #faf9f5;
        }

        .benefit-card {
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

        .benefit-card:nth-child(1) { animation-delay: 0s; }
        .benefit-card:nth-child(2) { animation-delay: 0.5s; }
        .benefit-card:nth-child(3) { animation-delay: 1s; }
        .benefit-card:nth-child(4) { animation-delay: 1.5s; }

        .benefit-card:hover {
            transform: translateX(15px) scale(1.03);
            box-shadow: 0 20px 45px rgba(43, 55, 106, 0.2);
            border-left-width: 10px;
            animation: none;
        }

        .benefit-card h4 {
            color: #2b376a;
            font-weight: 700;
            margin-bottom: 15px;
            font-size: 1.4rem;
            transition: all 0.3s ease;
        }

        .benefit-card:hover h4 {
            transform: translateX(5px);
        }

        .benefit-card h4 i {
            margin-right: 10px;
            color: #2b376a;
            transition: all 0.3s ease;
        }

        .benefit-card:hover h4 i {
            transform: rotate(360deg) scale(1.2);
        }

        .benefit-card p {
            color: #556799;
            margin: 0;
            line-height: 1.8;
            font-size: 1.05rem;
        }

        /* Form Section */
        .form-section {
            padding: 80px 0;
            background-color: #fff;
        }

        .property-form {
            max-width: 100%;
            background: var(--light);
            padding: 50px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            animation: float 6s ease-in-out infinite;
        }

        .form-row {
            margin-bottom: 25px;
        }

        .form-label {
            font-weight: 600;
            color: #2b376a;
            margin-bottom: 8px;
            font-size: 1rem;
        }

        .form-control, .form-select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            font-family: "Montserrat", sans-serif;
        }

        .form-control:focus, .form-select:focus {
            border-color: #2b376a;
            outline: none;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(43, 55, 106, 0.2);
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        .form-check-input {
            width: 20px;
            height: 20px;
            margin-right: 10px;
            cursor: pointer;
        }

        .form-check-label {
            color: #556799;
            cursor: pointer;
            font-size: 0.95rem;
        }

        .submit-btn {
            background-color: #2b376a;
            color: white;
            border: none;
            padding: 15px 50px;
            font-size: 1.2rem;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            font-weight: 700;
            box-shadow: 0 5px 20px rgba(43, 55, 106, 0.3);
            animation: pulse 3s ease-in-out infinite;
        }

        .submit-btn:hover {
            background-color: #556799;
            transform: scale(1.1);
            box-shadow: 0 15px 40px rgba(43, 55, 106, 0.5);
            animation: none;
        }

        .required {
            color: #dc3545;
            margin-left: 3px;
        }

        .form-section-title {
            color: #2b376a;
            font-size: 1.5rem;
            font-weight: 700;
            margin: 30px 0 20px;
            padding-bottom: 10px;
            border-bottom: 3px solid #2b376a;
        }

        /* How It Works Section */
        .how-it-works {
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

            .property-form {
                padding: 30px 20px;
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
            <h1 class="hero-title">Submit Property</h1>
            <p class="hero-subtitle">List your properties with us and connect with quality tenants seeking comfortable, reliable accommodations.</p>
        </div>
    </div>
</section>

<!-- Info Section -->
<section class="info-section" id="info">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">Partner With Us</h2>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="content-box">
                    <p>Landlords, we make it easy for you to list multiple properties! Simply fill out the form below with the details of your available accommodations, and we'll help connect you with potential tenants. Whether you have one unit or several, we'll ensure your properties reach the right audience.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Benefits Section -->
<section class="benefits-section" id="benefits">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">Why List With Us</h2>
                <p class="section-subtitle">Benefits of Partnering with Streamlined Stay Solutions</p>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6">
                <div class="benefit-card">
                    <h4><i class="fas fa-users"></i> Quality Tenants</h4>
                    <p>We connect you with vetted, professional tenants looking for reliable housing solutions</p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="benefit-card">
                    <h4><i class="fas fa-shield-alt"></i> Secure Transactions</h4>
                    <p>Safe and transparent rental agreements with proper documentation and verification</p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="benefit-card">
                    <h4><i class="fas fa-hand-holding-usd"></i> Consistent Income</h4>
                    <p>Maximize your rental income with our extensive network of corporate and long-term renters</p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="benefit-card">
                    <h4><i class="fas fa-headset"></i> Dedicated Support</h4>
                    <p>Our team handles inquiries, showings, and communications on your behalf</p>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Form Section -->
<section class="form-section" id="form">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">Property Submission Form</h2>
                <p class="section-subtitle">Please provide detailed information about your property</p>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <form class="property-form" id="propertyForm">
                    <!-- Owner Information -->
                    <h3 class="form-section-title"><i class="fas fa-user-circle"></i> Owner Information</h3>
                    
                    <div class="row">
                        <div class="col-md-6 form-row">
                            <label class="form-label">First Name <span class="required">*</span></label>
                            <input type="text" class="form-control" name="firstName" required>
                        </div>
                        <div class="col-md-6 form-row">
                            <label class="form-label">Last Name <span class="required">*</span></label>
                            <input type="text" class="form-control" name="lastName" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-row">
                            <label class="form-label">Email Address <span class="required">*</span></label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        <div class="col-md-6 form-row">
                            <label class="form-label">Phone Number <span class="required">*</span></label>
                            <input type="tel" class="form-control" name="phone" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <label class="form-label">Company Name (if applicable)</label>
                        <input type="text" class="form-control" name="company">
                    </div>

                    <!-- Property Information -->
                    <h3 class="form-section-title"><i class="fas fa-home"></i> Property Information</h3>

                    <div class="form-row">
                        <label class="form-label">Property Address <span class="required">*</span></label>
                        <input type="text" class="form-control" name="address" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-row">
                            <label class="form-label">City <span class="required">*</span></label>
                            <input type="text" class="form-control" name="city" required>
                        </div>
                        <div class="col-md-3 form-row">
                            <label class="form-label">State <span class="required">*</span></label>
                            <select class="form-select" name="state" required>
                                <option value="">Select</option>
                                <option value="1">1</option>
                                <option value="1.5">1.5</option>
                                <option value="2">2</option>
                                <option value="2.5">2.5</option>
                                <option value="3">3</option>
                                <option value="3.5">3.5</option>
                                <option value="4+">4+</option>
                            </select>
                        </div>
                        <div class="col-md-4 form-row">
                            <label class="form-label">Square Footage</label>
                            <input type="number" class="form-control" name="sqft" min="0">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-row">
                            <label class="form-label">Monthly Rent <span class="required">*</span></label>
                            <input type="number" class="form-control" name="rent" min="0" step="0.01" required>
                        </div>
                        <div class="col-md-6 form-row">
                            <label class="form-label">Security Deposit</label>
                            <input type="number" class="form-control" name="deposit" min="0" step="0.01">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-row">
                            <label class="form-label">Availability Date <span class="required">*</span></label>
                            <input type="date" class="form-control" name="availableDate" required>
                        </div>
                        <div class="col-md-6 form-row">
                            <label class="form-label">Lease Term</label>
                            <select class="form-select" name="leaseTerm">
                                <option value="">Select</option>
                                <option value="Month-to-Month">Month-to-Month</option>
                                <option value="3 Months">3 Months</option>
                                <option value="6 Months">6 Months</option>
                                <option value="1 Year">1 Year</option>
                                <option value="Flexible">Flexible</option>
                            </select>
                        </div>
                    </div>

                    <!-- Amenities -->
                    <h3 class="form-section-title"><i class="fas fa-star"></i> Amenities & Features</h3>

                    <div class="row">
                        <div class="col-md-6 form-row">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="furnished" id="furnished">
                                <label class="form-check-label" for="furnished">
                                    Furnished
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 form-row">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="parking" id="parking">
                                <label class="form-check-label" for="parking">
                                    Parking Available
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 form-row">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="laundry" id="laundry">
                                <label class="form-check-label" for="laundry">
                                    Laundry In-Unit
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 form-row">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="ac" id="ac">
                                <label class="form-check-label" for="ac">
                                    Air Conditioning
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 form-row">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="heating" id="heating">
                                <label class="form-check-label" for="heating">
                                    Heating
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 form-row">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="dishwasher" id="dishwasher">
                                <label class="form-check-label" for="dishwasher">
                                    Dishwasher
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 form-row">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="wifi" id="wifi">
                                <label class="form-check-label" for="wifi">
                                    Wi-Fi Included
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 form-row">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="gym" id="gym">
                                <label class="form-check-label" for="gym">
                                    Gym/Fitness Center
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 form-row">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="pool" id="pool">
                                <label class="form-check-label" for="pool">
                                    Pool
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 form-row">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="petFriendly" id="petFriendly">
                                <label class="form-check-label" for="petFriendly">
                                    Pet Friendly
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 form-row">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="balcony" id="balcony">
                                <label class="form-check-label" for="balcony">
                                    Balcony/Patio
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 form-row">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="storage" id="storage">
                                <label class="form-check-label" for="storage">
                                    Storage Space
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Utilities -->
                    <h3 class="form-section-title"><i class="fas fa-plug"></i> Utilities Included</h3>

                    <div class="row">
                        <div class="col-md-6 form-row">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="utilWater" id="utilWater">
                                <label class="form-check-label" for="utilWater">
                                    Water
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 form-row">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="utilElectric" id="utilElectric">
                                <label class="form-check-label" for="utilElectric">
                                    Electricity
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 form-row">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="utilGas" id="utilGas">
                                <label class="form-check-label" for="utilGas">
                                    Gas
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 form-row">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="utilTrash" id="utilTrash">
                                <label class="form-check-label" for="utilTrash">
                                    Trash/Recycling
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 form-row">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="utilInternet" id="utilInternet">
                                <label class="form-check-label" for="utilInternet">
                                    Internet
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6 form-row">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="utilCable" id="utilCable">
                                <label class="form-check-label" for="utilCable">
                                    Cable/Satellite TV
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Information -->
                    <h3 class="form-section-title"><i class="fas fa-file-alt"></i> Additional Information</h3>

                    <div class="form-row">
                        <label class="form-label">Property Description</label>
                        <textarea class="form-control" name="description" rows="5" placeholder="Describe your property, its location, nearby amenities, and any special features..."></textarea>
                    </div>

                    <div class="form-row">
                        <label class="form-label">Special Requirements or Preferences</label>
                        <textarea class="form-control" name="requirements" rows="3" placeholder="Any specific tenant requirements, restrictions, or additional information..."></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-row">
                            <label class="form-label">Preferred Contact Method</label>
                            <select class="form-select" name="contactMethod">
                                <option value="Email">Email</option>
                                <option value="Phone">Phone</option>
                                <option value="Either">Either</option>
                            </select>
                        </div>
                        <div class="col-md-6 form-row">
                            <label class="form-label">How did you hear about us?</label>
                            <select class="form-select" name="referralSource">
                                <option value="">Select</option>
                                <option value="Online Search">Online Search</option>
                                <option value="Social Media">Social Media</option>
                                <option value="Referral">Referral</option>
                                <option value="Advertisement">Advertisement</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <label class="form-label">Additional Comments or Questions</label>
                        <textarea class="form-control" name="comments" rows="3" placeholder="Any additional information you'd like to share..."></textarea>
                    </div>

                    <div class="form-row text-center" style="margin-top: 40px;">
                        <button type="submit" class="submit-btn">SUBMIT PROPERTY</button>
                    </div>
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
<!-- Supabase -->
<script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>

<script>
    // Initialize Supabase
    const supabase = window.supabase.createClient(
        'https://mivbvyexbmrylhaikbbn.supabase.co',  // Replace with your Supabase URL
        'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6Im1pdmJ2eWV4Ym1yeWxoYWlrYmJuIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NjMzMzUxMTQsImV4cCI6MjA3ODkxMTExNH0.KVw9iwwdweXp1XoFeH1JYBkPeKEdDsYTcHMGS-d-nrE'       // Replace with your anon/public key
    );

    // Form submission  
    document.getElementById('propertyForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // Show loading state
        const submitBtn = this.querySelector('.submit-btn');
        const originalText = submitBtn.textContent;
        submitBtn.textContent = 'SUBMITTING...';
        submitBtn.disabled = true;
        
        // Get form data
        const formData = new FormData(this);
        const data = {
            // Owner Information
            first_name: formData.get('firstName'),
            last_name: formData.get('lastName'),
            email: formData.get('email'),
            phone: formData.get('phone'),
            company: formData.get('company'),
            
            // Property Information
            address: formData.get('address'),
            city: formData.get('city'),
            state: formData.get('state'),
            sqft: formData.get('sqft'),
            rent: formData.get('rent'),
            deposit: formData.get('deposit'),
            available_date: formData.get('availableDate'),
            lease_term: formData.get('leaseTerm'),
            
            // Amenities (checkboxes)
            furnished: document.getElementById('furnished').checked,
            parking: document.getElementById('parking').checked,
            laundry: document.getElementById('laundry').checked,
            ac: document.getElementById('ac').checked,
            heating: document.getElementById('heating').checked,
            dishwasher: document.getElementById('dishwasher').checked,
            wifi: document.getElementById('wifi').checked,
            gym: document.getElementById('gym').checked,
            pool: document.getElementById('pool').checked,
            pet_friendly: document.getElementById('petFriendly').checked,
            balcony: document.getElementById('balcony').checked,
            storage: document.getElementById('storage').checked,
            
            // Utilities (checkboxes)
            util_water: document.getElementById('utilWater').checked,
            util_electric: document.getElementById('utilElectric').checked,
            util_gas: document.getElementById('utilGas').checked,
            util_trash: document.getElementById('utilTrash').checked,
            util_internet: document.getElementById('utilInternet').checked,
            util_cable: document.getElementById('utilCable').checked,
            
            // Additional Information
            description: formData.get('description'),
            requirements: formData.get('requirements'),
            contact_method: formData.get('contactMethod'),
            referral_source: formData.get('referralSource'),
            comments: formData.get('comments')
        };
        
        // Send to Supabase
        const { data: result, error } = await supabase
            .from('properties')
            .insert([data]);
        
        if (error) {
            console.error('Error:', error);
            alert('Error submitting property: ' + error.message);
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
        } else {
            alert('Thank you for submitting your property! Our team will review your listing and contact you within 24-48 hours.');
            this.reset();
            window.scrollTo({ top: 0, behavior: 'smooth' });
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

    // Add animation on scroll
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

    // Observe elements
    document.querySelectorAll('.benefit-card, .step-item').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });
</script>
</body>
