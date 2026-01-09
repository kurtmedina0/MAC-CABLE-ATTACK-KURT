<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>United States Housing Locations | Streamlined Stay Solutions</title>
    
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
                        url('https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=2000&q=80') no-repeat center center/cover;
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

        /* Introduction Section */
        .intro-section {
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

        /* Locations Section */
        .locations-section {
            padding: 80px 0;
            background-color: #faf9f5;
        }

        .state-card {
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            margin-bottom: 30px;
            border-left: 6px solid #2b376a;
            animation: shimmer 4s ease-in-out infinite;
        }

        .state-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 45px rgba(43, 55, 106, 0.2);
            border-left-width: 10px;
            animation: none;
        }

        .state-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .state-header:hover {
            transform: translateX(5px);
        }

        .state-icon {
            font-size: 2rem;
            color: #2b376a;
            margin-right: 15px;
            transition: all 0.4s ease;
        }

        .state-card:hover .state-icon {
            transform: rotate(360deg) scale(1.2);
        }

        .state-name {
            font-size: 1.6rem;
            font-weight: 700;
            color: #2b376a;
            margin: 0;
            flex-grow: 1;
        }

        .toggle-icon {
            font-size: 1.3rem;
            color: #2b376a;
            transition: transform 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        .state-card.active .toggle-icon {
            transform: rotate(180deg);
        }

        .cities-list {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .state-card.active .cities-list {
            max-height: 1000px;
        }

        .city-item {
            display: inline-block;
            background: #f0f0f5;
            color: #556799;
            padding: 8px 16px;
            margin: 5px 5px 5px 0;
            border-radius: 20px;
            font-size: 1rem;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .city-item:hover {
            background: #2b376a;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(43, 55, 106, 0.3);
            border-color: #556799;
        }

        /* Stats Section */
        .stats-section {
            padding: 80px 0;
            background: linear-gradient(135deg, #2b376a 0%, #556799 100%);
            color: white;
            text-align: center;
        }

        .stats-section .section-title {
            color: white;
        }

        .stat-box {
            padding: 30px;
            transition: all 0.4s ease;
            animation: float 5s ease-in-out infinite;
        }

        .stat-box:nth-child(1) { animation-delay: 0s; }
        .stat-box:nth-child(2) { animation-delay: 0.5s; }
        .stat-box:nth-child(3) { animation-delay: 1s; }
        .stat-box:nth-child(4) { animation-delay: 1.5s; }

        .stat-box:hover {
            transform: scale(1.1);
        }

        .stat-icon {
            font-size: 3.5rem;
            margin-bottom: 20px;
            animation: pulse 2s ease-in-out infinite;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .stat-label {
            font-size: 1.2rem;
            opacity: 0.9;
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

        /* Search Section */
        .search-section {
            padding: 40px 0;
            background-color: #fff;
            position: sticky;
            top: 8%;
            z-index: 100;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .search-box {
            max-width: 600px;
            margin: 0 auto;
            position: relative;
        }

        .search-input {
            width: 100%;
            padding: 15px 50px 15px 20px;
            border: 2px solid #2b376a;
            border-radius: 50px;
            font-size: 1.1rem;
            font-family: "Montserrat", sans-serif;
            transition: all 0.3s ease;
        }

        .search-input:focus {
            outline: none;
            box-shadow: 0 5px 20px rgba(43, 55, 106, 0.2);
            transform: translateY(-2px);
        }

        .search-icon {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #2b376a;
            font-size: 1.3rem;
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

            .state-name {
                font-size: 1.3rem;
            }

            .stat-number {
                font-size: 2.2rem;
            }

            .cta-banner h2 {
                font-size: 2rem;
            }

            .cta-banner p {
                font-size: 1.1rem;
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

            .state-card {
                padding: 25px;
            }

            .state-name {
                font-size: 1.2rem;
            }

            .content-box {
                padding: 30px;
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
            <h1 class="hero-title">United States Housing Locations</h1>
            <p class="hero-subtitle">Discover our nationwide network of premium furnished housing accommodations</p>
        </div>
    </div>
</section>

<!-- Introduction Section -->
<section class="intro-section">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">Your Trusted Housing Partner Across America</h2>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="content-box">
                    <p>Streamlined Stay Solutions offers fully furnished housing accommodations across the United States. Whether you need corporate housing, emergency lodging, or temporary stays, we have properties available in major cities and regions nationwide. Browse our comprehensive location directory to find the perfect housing solution near you.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Search Section -->
<section class="search-section">
    <div class="container">
        <div class="search-box">
            <input type="text" id="searchInput" class="search-input" placeholder="Search for a state or city...">
            <i class="fas fa-search search-icon"></i>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
    <div class="container">
        <h2 class="section-title">Our Nationwide Presence</h2>
        <div class="row">
            <div class="col-md-3 col-6">
                <div class="stat-box">
                    <div class="stat-icon"><i class="fas fa-map-marked-alt"></i></div>
                    <div class="stat-number">39</div>
                    <div class="stat-label">States</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-box">
                    <div class="stat-icon"><i class="fas fa-city"></i></div>
                    <div class="stat-number">200+</div>
                    <div class="stat-label">Cities</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-box">
                    <div class="stat-icon"><i class="fas fa-home"></i></div>
                    <div class="stat-number">1000+</div>
                    <div class="stat-label">Properties</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-box">
                    <div class="stat-icon"><i class="fas fa-users"></i></div>
                    <div class="stat-number">10K+</div>
                    <div class="stat-label">Satisfied Guests</div>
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
                <h2 class="section-title">Browse By State</h2>
                <p class="section-subtitle">Click on any state to view available cities</p>
            </div>
        </div>
        <div class="row" id="statesList">
            <!-- Alabama -->
            <div class="col-lg-6 col-12">
                <div class="state-card" data-state="alabama">
                    <div class="state-header">
                        <i class="fas fa-map-marker-alt state-icon"></i>
                        <h3 class="state-name">Alabama</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Birmingham</span>
                        <span class="city-item">Decatur</span>
                        <span class="city-item">Montgomery</span>
                        <span class="city-item">Madison</span>
                    </div>
                </div>
            </div>

            <!-- Arizona -->
            <div class="col-lg-6 col-12">
                <div class="state-card" data-state="arizona">
                    <div class="state-header">
                        <i class="fas fa-map-marker-alt state-icon"></i>
                        <h3 class="state-name">Arizona</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Phoenix</span>
                        <span class="city-item">Buckeye</span>
                        <span class="city-item">Chandler</span>
                        <span class="city-item">Gilbert</span>
                        <span class="city-item">Glendale</span>
                        <span class="city-item">Laveen</span>
                        <span class="city-item">Maricopa</span>
                        <span class="city-item">Mesa</span>
                        <span class="city-item">Peoria</span>
                        <span class="city-item">Scottsdale</span>
                        <span class="city-item">Surprise</span>
                        <span class="city-item">Tempe</span>
                        <span class="city-item">Tucson</span>
                    </div>
                </div>
            </div>

            <!-- California -->
            <div class="col-lg-6 col-12">
                <div class="state-card" data-state="california">
                    <div class="state-header">
                        <i class="fas fa-map-marker-alt state-icon"></i>
                        <h3 class="state-name">California</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Alameda</span>
                        <span class="city-item">Anaheim</span>
                        <span class="city-item">Bakersfield</span>
                        <span class="city-item">Beverly Hills</span>
                        <span class="city-item">Burbank</span>
                        <span class="city-item">Camarillo</span>
                        <span class="city-item">Canoga Park</span>
                        <span class="city-item">Carlsbad</span>
                        <span class="city-item">Chula Vista</span>
                        <span class="city-item">El Cajon</span>
                        <span class="city-item">Encinitas</span>
                        <span class="city-item">Escondido</span>
                        <span class="city-item">Fresno</span>
                        <span class="city-item">Fullerton</span>
                        <span class="city-item">Glendale</span>
                        <span class="city-item">Hayward</span>
                        <span class="city-item">Huntington Beach</span>
                        <span class="city-item">Imperial Beach</span>
                        <span class="city-item">Inglewood</span>
                        <span class="city-item">Lancaster</span>
                        <span class="city-item">Long Beach</span>
                        <span class="city-item">Los Angeles</span>
                        <span class="city-item">Marina Del Rey</span>
                        <span class="city-item">Oakland</span>
                        <span class="city-item">Oceanside</span>
                        <span class="city-item">Pasadena</span>
                        <span class="city-item">Point Loma</span>
                        <span class="city-item">Reseda</span>
                        <span class="city-item">Riverside</span>
                        <span class="city-item">Sacramento</span>
                        <span class="city-item">San Diego</span>
                        <span class="city-item">San Francisco</span>
                        <span class="city-item">San Jose</span>
                        <span class="city-item">San Mateo</span>
                        <span class="city-item">Santa Monica</span>
                        <span class="city-item">Venice</span>
                        <span class="city-item">West Hills</span>
                        <span class="city-item">Woodland Hills</span>
                    </div>
                </div>
            </div>

            <!-- Colorado -->
            <div class="col-lg-6 col-12">
                <div class="state-card" data-state="colorado">
                    <div class="state-header">
                        <i class="fas fa-map-marker-alt state-icon"></i>
                        <h3 class="state-name">Colorado</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Boulder</span>
                        <span class="city-item">Colorado Springs</span>
                        <span class="city-item">Denver</span>
                    </div>
                </div>
            </div>

            <!-- Connecticut -->
            <div class="col-lg-6 col-12">
                <div class="state-card" data-state="connecticut">
                    <div class="state-header">
                        <i class="fas fa-map-marker-alt state-icon"></i>
                        <h3 class="state-name">Connecticut</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Bridgeport</span>
                        <span class="city-item">Hartford</span>
                        <span class="city-item">Middletown</span>
                        <span class="city-item">New Haven</span>
                    </div>
                </div>
            </div>

            <!-- Delaware -->
            <div class="col-lg-6 col-12">
                <div class="state-card" data-state="delaware">
                    <div class="state-header">
                        <i class="fas fa-map-marker-alt state-icon"></i>
                        <h3 class="state-name">Delaware</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Clayton</span>
                        <span class="city-item">Dover</span>
                        <span class="city-item">Newark</span>
                    </div>
                </div>
            </div>

            <!-- District of Columbia -->
            <div class="col-lg-6 col-12">
                <div class="state-card" data-state="district-of-columbia">
                    <div class="state-header">
                        <i class="fas fa-map-marker-alt state-icon"></i>
                        <h3 class="state-name">District of Columbia</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Washington DC</span>
                    </div>
                </div>
            </div>

            <!-- Florida -->
            <div class="col-lg-6 col-12">
                <div class="state-card" data-state="florida">
                    <div class="state-header">
                        <i class="fas fa-map-marker-alt state-icon"></i>
                        <h3 class="state-name">Florida</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Apopka</span>
                        <span class="city-item">Brandon</span>
                        <span class="city-item">Clearwater</span>
                        <span class="city-item">Davenport</span>
                        <span class="city-item">Destin</span>
                        <span class="city-item">Jacksonville</span>
                        <span class="city-item">Kissimmee</span>
                        <span class="city-item">Largo</span>
                        <span class="city-item">Miami</span>
                        <span class="city-item">Orlando</span>
                        <span class="city-item">Ocala</span>
                        <span class="city-item">St. Petersburg</span>
                        <span class="city-item">Tallahassee</span>
                        <span class="city-item">Tampa</span>
                    </div>
                </div>
            </div>

            <!-- Georgia -->
            <div class="col-lg-6 col-12">
                <div class="state-card" data-state="georgia">
                    <div class="state-header">
                        <i class="fas fa-map-marker-alt state-icon"></i>
                        <h3 class="state-name">Georgia</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Albany</span>
                        <span class="city-item">Alpharetta</span>
                        <span class="city-item">Atlanta</span>
                        <span class="city-item">Augusta</span>
                        <span class="city-item">Columbus</span>
                        <span class="city-item">Decatur</span>
                        <span class="city-item">Lawrenceville</span>
                        <span class="city-item">Marietta</span>
                        <span class="city-item">Savannah</span>
                    </div>
                </div>
            </div>

            <!-- Idaho -->
            <div class="col-lg-6 col-12">
                <div class="state-card" data-state="idaho">
                    <div class="state-header">
                        <i class="fas fa-map-marker-alt state-icon"></i>
                        <h3 class="state-name">Idaho</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Burley</span>
                        <span class="city-item">Caldwell</span>
                        <span class="city-item">Meridian</span>
                        <span class="city-item">Rupert</span>
                    </div>
                </div>
            </div>

            <!-- Illinois -->
            <div class="col-lg-6 col-12">
                <div class="state-card" data-state="illinois">
                    <div class="state-header">
                        <i class="fas fa-map-marker-alt state-icon"></i>
                        <h3 class="state-name">Illinois</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Chicago</span>
                        <span class="city-item">Crystal Lake</span>
                        <span class="city-item">Elmhurst</span>
                        <span class="city-item">Lake Zurich</span>
                        <span class="city-item">Rockford</span>
                        <span class="city-item">Wheaton</span>
                    </div>
                </div>
            </div>

            <!-- Indiana -->
            <div class="col-lg-6 col-12">
                <div class="state-card" data-state="indiana">
                    <div class="state-header">
                        <i class="fas fa-map-marker-alt state-icon"></i>
                        <h3 class="state-name">Indiana</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Indianapolis</span>
                    </div>
                </div>
            </div>

            <!-- Louisiana -->
            <div class="col-lg-6 col-12">
                <div class="state-card" data-state="louisiana">
                    <div class="state-header">
                        <i class="fas fa-map-marker-alt state-icon"></i>
                        <h3 class="state-name">Louisiana</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">New Orleans</span>
                    </div>
                </div>
            </div>

            <!-- Maryland -->
            <div class="col-lg-6 col-12">
                <div class="state-card" data-state="maryland">
                    <div class="state-header">
                        <i class="fas fa-map-marker-alt state-icon"></i>
                        <h3 class="state-name">Maryland</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Baltimore</span>
                        <span class="city-item">Silver Spring</span>
                        <span class="city-item">Montgomery Village</span>
                        <span class="city-item">Rockville</span>
                    </div>
                </div>
            </div>

            <!-- Massachusetts -->
            <div class="col-lg-6 col-12">
                <div class="state-card" data-state="massachusetts">
                    <div class="state-header">
                        <i class="fas fa-map-marker-alt state-icon"></i>
                        <h3 class="state-name">Massachusetts</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Boston</span>
                    </div>
                </div>
            </div>

            <!-- Michigan -->
            <div class="col-lg-6 col-12">
                <div class="state-card" data-state="michigan">
                    <div class="state-header">
                        <i class="fas fa-map-marker-alt state-icon"></i>
                        <h3 class="state-name">Michigan</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Detroit</span>
                    </div>
                </div>
            </div>

            <!-- Missouri -->
            <div class="col-lg-6 col-12">
                <div class="state-card" data-state="missouri">
                    <div class="state-header">
                        <i class="fas fa-map-marker-alt state-icon"></i>
                        <h3 class="state-name">Missouri</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Kansas City</span>
                        <span class="city-item">St. Louis</span>
                    </div>
                </div>
            </div>

            <!-- Montana -->
            <div class="col-lg-6 col-12">
                <div class="state-card" data-state="montana">
                    <div class="state-header">
                        <i class="fas fa-map-marker-alt state-icon"></i>
                        <h3 class="state-name">Montana</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Billings</span>
                        <span class="city-item">Miles City</span>
                    </div>
                </div>
            </div>

            <!-- Nevada -->
            <div class="col-lg-6 col-12">
                <div class="state-card" data-state="nevada">
                    <div class="state-header">
                        <i class="fas fa-map-marker-alt state-icon"></i>
                        <h3 class="state-name">Nevada</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Las Vegas</span>
                    </div>
                </div>
            </div>

            <!-- New Mexico -->
            <div class="col-lg-6 col-12">
                <div class="state-card" data-state="new-mexico">
                    <div class="state-header">
                        <i class="fas fa-map-marker-alt state-icon"></i>
                        <h3 class="state-name">New Mexico</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Albuquerque</span>
                    </div>
                </div>
            </div>

            <!-- New York -->
            <div class="col-lg-6 col-12">
                <div class="state-card" data-state="new-york">
                    <div class="state-header">
                        <i class="fas fa-map-marker-alt state-icon"></i>
                        <h3 class="state-name">New York</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Manhattan</span>
                        <span class="city-item">New York</span>
                    </div>
                </div>
            </div>

            <!-- North Carolina -->
            <div class="col-lg-6 col-12">
                <div class="state-card" data-state="north-carolina">
                    <div class="state-header">
                        <i class="fas fa-map-marker-alt state-icon"></i>
                        <h3 class="state-name">North Carolina</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Asheville</span>
                        <span class="city-item">Charlotte</span>
                        <span class="city-item">Greensboro</span>
                        <span class="city-item">Raleigh</span>
                        <span class="city-item">Canton</span>
                        <span class="city-item">Fayetteville</span>
                        <span class="city-item">Gastonia</span>
                        <span class="city-item">Hendersonville</span>
                        <span class="city-item">Hickory</span>
                        <span class="city-item">Waynesville</span>
                    </div>
                </div>
            </div>

            <!-- Ohio -->
            <div class="col-lg-6 col-12">
                <div class="state-card" data-state="ohio">
                    <div class="state-header">
                        <i class="fas fa-map-marker-alt state-icon"></i>
                        <h3 class="state-name">Ohio</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Cincinnati</span>
                        <span class="city-item">Cleveland</span>
                        <span class="city-item">Columbus</span>
                    </div>
                </div>
            </div>

            <!-- Oklahoma -->
            <div class="col-lg-6 col-12">
                <div class="state-card" data-state="oklahoma">
                    <div class="state-header">
                        <i class="fas fa-map-marker-alt state-icon"></i>
                        <h3 class="state-name">Oklahoma</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Oklahoma City</span>
                    </div>
                </div>
            </div>

            <!-- Oregon -->
            <div class="col-lg-6 col-12">
                <div class="state-card" data-state="oregon">
                    <div class="state-header">
                        <i class="fas fa-map-marker-alt state-icon"></i>
                        <h3 class="state-name">Oregon</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Beaverton</span>
                        <span class="city-item">Corvallis</span>
                        <span class="city-item">Newberg</span>
                        <span class="city-item">Portland</span>
                        <span class="city-item">Salem</span>
                        <span class="city-item">Tigard</span>
                    </div>
                </div>
            </div>

            <!-- Pennsylvania -->
            <div class="col-lg-6 col-12">
                <div class="state-card" data-state="pennsylvania">
                    <div class="state-header">
                        <i class="fas fa-map-marker-alt state-icon"></i>
                        <h3 class="state-name">Pennsylvania</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Philadelphia</span>
                        <span class="city-item">Pittsburgh</span>
                    </div>
                </div>
            </div>

            <!-- South Carolina -->
            <div class="col-lg-6 col-12">
                <div class="state-card" data-state="south-carolina">
                    <div class="state-header">
                        <i class="fas fa-map-marker-alt state-icon"></i>
                        <h3 class="state-name">South Carolina</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Charleston</span>
                    </div>
                </div>
            </div>

            <!-- Tennessee -->
            <div class="col-lg-6 col-12">
                <div class="state-card" data-state="tennessee">
                    <div class="state-header">
                        <i class="fas fa-map-marker-alt state-icon"></i>
                        <h3 class="state-name">Tennessee</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Antioch</span>
                        <span class="city-item">Bluff City</span>
                        <span class="city-item">Bristol</span>
                        <span class="city-item">Chattanooga</span>
                        <span class="city-item">Clarksville</span>
                        <span class="city-item">Johnson City</span>
                        <span class="city-item">Jonesborough</span>
                        <span class="city-item">Kingsport</span>
                        <span class="city-item">Knoxville</span>
                        <span class="city-item">Memphis</span>
                        <span class="city-item">Murfreesboro</span>
                        <span class="city-item">Nashville</span>
                    </div>
                </div>
            </div>

            <!-- Texas -->
            <div class="col-lg-6 col-12">
                <div class="state-card" data-state="texas">
                    <div class="state-header">
                        <i class="fas fa-map-marker-alt state-icon"></i>
                        <h3 class="state-name">Texas</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Arlington</span>
                        <span class="city-item">Austin</span>
                        <span class="city-item">Dallas</span>
                        <span class="city-item">El Paso</span>
                        <span class="city-item">Fort Worth</span>
                        <span class="city-item">Houston</span>
                        <span class="city-item">Irving</span>
                        <span class="city-item">Plano</span>
                        <span class="city-item">San Antonio</span>
                        <span class="city-item">Spring</span>
                        <span class="city-item">The Woodlands</span>
                    </div>
                </div>
            </div>

            <!-- Utah -->
            <div class="col-lg-6 col-12">
                <div class="state-card" data-state="utah">
                    <div class="state-header">
                        <i class="fas fa-map-marker-alt state-icon"></i>
                        <h3 class="state-name">Utah</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Salt Lake City</span>
                    </div>
                </div>
            </div>

            <!-- Virginia -->
            <div class="col-lg-6 col-12">
                <div class="state-card" data-state="virginia">
                    <div class="state-header">
                        <i class="fas fa-map-marker-alt state-icon"></i>
                        <h3 class="state-name">Virginia</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Alexandria</span>
                        <span class="city-item">Norfolk</span>
                        <span class="city-item">Richmond</span>
                        <span class="city-item">Virginia Beach</span>
                    </div>
                </div>
            </div>

            <!-- Washington -->
            <div class="col-lg-6 col-12">
                <div class="state-card" data-state="washington">
                    <div class="state-header">
                        <i class="fas fa-map-marker-alt state-icon"></i>
                        <h3 class="state-name">Washington</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Kirkland</span>
                        <span class="city-item">Renton</span>
                        <span class="city-item">Seattle</span>
                        <span class="city-item">Shoreline</span>
                        <span class="city-item">Spokane</span>
                        <span class="city-item">Tacoma</span>
                        <span class="city-item">Vancouver</span>
                    </div>
                </div>
            </div>

            <!-- Wisconsin -->
            <div class="col-lg-6 col-12">
                <div class="state-card" data-state="wisconsin">
                    <div class="state-header">
                        <i class="fas fa-map-marker-alt state-icon"></i>
                        <h3 class="state-name">Wisconsin</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Milwaukee</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Banner -->
<section class="cta-banner">
    <div class="container">
        <h2>Find Your Perfect Location Today</h2>
        <p>Ready to secure quality housing in your desired location? Contact us to explore available properties across the United States.</p>
        <a href="#contact" class="cta-btn">Get Started Now</a>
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
    // State card toggle functionality
    document.querySelectorAll('.state-header').forEach(header => {
        header.addEventListener('click', () => {
            const stateCard = header.parentElement;
            const isActive = stateCard.classList.contains('active');
            
            // Close all other cards
            document.querySelectorAll('.state-card').forEach(card => {
                card.classList.remove('active');
            });
            
            // Toggle current card
            if (!isActive) {
                stateCard.classList.add('active');
            }
        });
    });

    // Search functionality
    const searchInput = document.getElementById('searchInput');
    const stateCards = document.querySelectorAll('.state-card');

    searchInput.addEventListener('input', (e) => {
        const searchTerm = e.target.value.toLowerCase().trim();
        
        stateCards.forEach(card => {
            const stateName = card.querySelector('.state-name').textContent.toLowerCase();
            const cities = Array.from(card.querySelectorAll('.city-item'))
                .map(city => city.textContent.toLowerCase());
            
            const stateMatch = stateName.includes(searchTerm);
            const cityMatch = cities.some(city => city.includes(searchTerm));
            
            if (searchTerm === '' || stateMatch || cityMatch) {
                card.style.display = '';
                
                // If searching for a city, expand the matching state
                if (cityMatch && searchTerm !== '') {
                    card.classList.add('active');
                    
                    // Highlight matching cities
                    card.querySelectorAll('.city-item').forEach(cityItem => {
                        if (cityItem.textContent.toLowerCase().includes(searchTerm)) {
                            cityItem.style.background = '#2b376a';
                            cityItem.style.color = 'white';
                            cityItem.style.transform = 'scale(1.05)';
                        } else {
                            cityItem.style.background = '';
                            cityItem.style.color = '';
                            cityItem.style.transform = '';
                        }
                    });
                }
            } else {
                card.style.display = 'none';
            }
        });
        
        // Reset highlights when search is cleared
        if (searchTerm === '') {
            document.querySelectorAll('.city-item').forEach(cityItem => {
                cityItem.style.background = '';
                cityItem.style.color = '';
                cityItem.style.transform = '';
            });
            document.querySelectorAll('.state-card').forEach(card => {
                card.classList.remove('active');
            });
        }
    });

    // Form submission
    document.querySelector('.corporate-form').addEventListener('submit', (e) => {
        e.preventDefault();
        alert('Thank you for contacting us! We will respond to your inquiry as soon as possible.');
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

    // Count animation on scroll
    const observerOptions = {
        threshold: 0.5,
        rootMargin: '0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counters = entry.target.querySelectorAll('.stat-number');
                counters.forEach(counter => {
                    const target = counter.textContent;
                    const number = parseInt(target.replace(/\D/g, ''));
                    const suffix = target.replace(/[0-9]/g, '');
                    let current = 0;
                    const increment = number / 50;
                    const timer = setInterval(() => {
                        current += increment;
                        if (current >= number) {
                            counter.textContent = number + suffix;
                            clearInterval(timer);
                        } else {
                            counter.textContent = Math.floor(current) + suffix;
                        }
                    }, 30);
                });
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    const statsSection = document.querySelector('.stats-section');
    if (statsSection) {
        observer.observe(statsSection);
    }
</script>

</body>
</html>