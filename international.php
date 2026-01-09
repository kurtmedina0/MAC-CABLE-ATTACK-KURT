<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>International Housing Locations | Streamlined Stay Solutions</title>
    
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
                        url('https://images.unsplash.com/photo-1488646953014-85cb44e25828?auto=format&fit=crop&w=2000&q=80') no-repeat center center/cover;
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

        /* What is International Housing Section */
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

        /* Locations Section */
        .locations-section {
            padding: 80px 0;
            background-color: #faf9f5;
        }

        .country-card {
            background: white;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            margin-bottom: 30px;
            border-left: 6px solid #2b376a;
            animation: shimmer 4s ease-in-out infinite;
        }

        .country-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 45px rgba(43, 55, 106, 0.2);
            border-left-width: 10px;
            animation: none;
        }

        .country-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .country-header:hover {
            transform: translateX(5px);
        }

        .country-icon {
            font-size: 2rem;
            color: #2b376a;
            margin-right: 15px;
            transition: all 0.4s ease;
        }

        .country-card:hover .country-icon {
            transform: rotate(360deg) scale(1.2);
        }

        .country-name {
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

        .country-card.active .toggle-icon {
            transform: rotate(180deg);
        }

        .cities-list {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .country-card.active .cities-list {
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

        /* Why Choose Section */
        .why-choose-section {
            padding: 80px 0;
            background-color: #fff;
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

        /* Services Section */
        .services-section {
            padding: 80px 0;
            background-color: #faf9f5;
        }

        .service-card {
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

        .service-card:nth-child(1) { animation-delay: 0s; }
        .service-card:nth-child(2) { animation-delay: 0.5s; }
        .service-card:nth-child(3) { animation-delay: 1s; }
        .service-card:nth-child(4) { animation-delay: 1.5s; }

        .service-card:hover {
            transform: translateX(15px) scale(1.03);
            box-shadow: 0 20px 45px rgba(43, 55, 106, 0.2);
            border-left-width: 10px;
            animation: none;
        }

        .service-card h4 {
            color: #2b376a;
            font-weight: 700;
            margin-bottom: 15px;
            font-size: 1.4rem;
            transition: all 0.3s ease;
        }

        .service-card:hover h4 {
            transform: translateX(5px);
        }

        .service-card h4 i {
            margin-right: 10px;
            color: #2b376a;
            transition: all 0.3s ease;
        }

        .service-card:hover h4 i {
            transform: rotate(360deg) scale(1.2);
        }

        .service-card p {
            color: #556799;
            margin: 0;
            line-height: 1.8;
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

            .country-name {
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

            .country-card {
                padding: 25px;
            }

            .country-name {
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
            <h1 class="hero-title">International Housing Locations</h1>
            <p class="hero-subtitle">Global accommodations for professionals, expatriates, and international travelers worldwide</p>
        </div>
    </div>
</section>

<!-- What is International Housing Section -->
<section class="what-is-section" id="what-is">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">Your Global Housing Partner</h2>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="content-box">
                    <p>Streamlined Stay Solutions extends its premium furnished housing services beyond borders, providing comfortable and convenient accommodations for international assignments, expatriate relocations, and global business travel. Whether you're working abroad, relocating overseas, or managing international projects, we offer fully equipped properties in key cities worldwide to ensure a seamless transition and comfortable stay.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Search Section -->
<section class="search-section">
    <div class="container">
        <div class="search-box">
            <input type="text" id="searchInput" class="search-input" placeholder="Search for a country or city...">
            <i class="fas fa-search search-icon"></i>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
    <div class="container">
        <h2 class="section-title">Our Global Presence</h2>
        <div class="row">
            <div class="col-md-3 col-6">
                <div class="stat-box">
                    <div class="stat-icon"><i class="fas fa-globe"></i></div>
                    <div class="stat-number">25+</div>
                    <div class="stat-label">Countries</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-box">
                    <div class="stat-icon"><i class="fas fa-city"></i></div>
                    <div class="stat-number">100+</div>
                    <div class="stat-label">Cities</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-box">
                    <div class="stat-icon"><i class="fas fa-home"></i></div>
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Properties</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-box">
                    <div class="stat-icon"><i class="fas fa-users"></i></div>
                    <div class="stat-number">5K+</div>
                    <div class="stat-label">International Guests</div>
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
                <h2 class="section-title">Browse By Country</h2>
                <p class="section-subtitle">Click on any country to view available cities</p>
            </div>
        </div>
        <div class="row" id="countriesList">
            <!-- United Kingdom -->
            <div class="col-lg-6 col-12">
                <div class="country-card" data-country="united-kingdom">
                    <div class="country-header">
                        <i class="fas fa-map-marker-alt country-icon"></i>
                        <h3 class="country-name">United Kingdom</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">London</span>
                        <span class="city-item">Manchester</span>
                        <span class="city-item">Birmingham</span>
                        <span class="city-item">Edinburgh</span>
                        <span class="city-item">Glasgow</span>
                        <span class="city-item">Bristol</span>
                        <span class="city-item">Leeds</span>
                        <span class="city-item">Liverpool</span>
                    </div>
                </div>
            </div>

            <!-- Canada -->
            <div class="col-lg-6 col-12">
                <div class="country-card" data-country="canada">
                    <div class="country-header">
                        <i class="fas fa-map-marker-alt country-icon"></i>
                        <h3 class="country-name">Canada</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Toronto</span>
                        <span class="city-item">Vancouver</span>
                        <span class="city-item">Montreal</span>
                        <span class="city-item">Calgary</span>
                        <span class="city-item">Ottawa</span>
                        <span class="city-item">Edmonton</span>
                        <span class="city-item">Winnipeg</span>
                    </div>
                </div>
            </div>

            <!-- Germany -->
            <div class="col-lg-6 col-12">
                <div class="country-card" data-country="germany">
                    <div class="country-header">
                        <i class="fas fa-map-marker-alt country-icon"></i>
                        <h3 class="country-name">Germany</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Berlin</span>
                        <span class="city-item">Munich</span>
                        <span class="city-item">Frankfurt</span>
                        <span class="city-item">Hamburg</span>
                        <span class="city-item">Cologne</span>
                        <span class="city-item">Stuttgart</span>
                        <span class="city-item">Düsseldorf</span>
                    </div>
                </div>
            </div>

            <!-- France -->
            <div class="col-lg-6 col-12">
                <div class="country-card" data-country="france">
                    <div class="country-header">
                        <i class="fas fa-map-marker-alt country-icon"></i>
                        <h3 class="country-name">France</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Paris</span>
                        <span class="city-item">Lyon</span>
                        <span class="city-item">Marseille</span>
                        <span class="city-item">Nice</span>
                        <span class="city-item">Toulouse</span>
                        <span class="city-item">Bordeaux</span>
                        <span class="city-item">Strasbourg</span>
                    </div>
                </div>
            </div>

            <!-- Australia -->
            <div class="col-lg-6 col-12">
                <div class="country-card" data-country="australia">
                    <div class="country-header">
                        <i class="fas fa-map-marker-alt country-icon"></i>
                        <h3 class="country-name">Australia</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Sydney</span>
                        <span class="city-item">Melbourne</span>
                        <span class="city-item">Brisbane</span>
                        <span class="city-item">Perth</span>
                        <span class="city-item">Adelaide</span>
                        <span class="city-item">Canberra</span>
                    </div>
                </div>
            </div>

            <!-- Japan -->
            <div class="col-lg-6 col-12">
                <div class="country-card" data-country="japan">
                    <div class="country-header">
                        <i class="fas fa-map-marker-alt country-icon"></i>
                        <h3 class="country-name">Japan</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Tokyo</span>
                        <span class="city-item">Osaka</span>
                        <span class="city-item">Kyoto</span>
                        <span class="city-item">Yokohama</span>
                        <span class="city-item">Nagoya</span>
                        <span class="city-item">Fukuoka</span>
                    </div>
                </div>
            </div>

            <!-- Singapore -->
            <div class="col-lg-6 col-12">
                <div class="country-card" data-country="singapore">
                    <div class="country-header">
                        <i class="fas fa-map-marker-alt country-icon"></i>
                        <h3 class="country-name">Singapore</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Singapore City</span>
                        <span class="city-item">Marina Bay</span>
                        <span class="city-item">Orchard</span>
                        <span class="city-item">Sentosa</span>
                    </div>
                </div>
            </div>

            <!-- Netherlands -->
            <div class="col-lg-6 col-12">
                <div class="country-card" data-country="netherlands">
                    <div class="country-header">
                        <i class="fas fa-map-marker-alt country-icon"></i>
                        <h3 class="country-name">Netherlands</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Amsterdam</span>
                        <span class="city-item">Rotterdam</span>
                        <span class="city-item">The Hague</span>
                        <span class="city-item">Utrecht</span>
                        <span class="city-item">Eindhoven</span>
                    </div>
                </div>
            </div>

            <!-- Spain -->
            <div class="col-lg-6 col-12">
                <div class="country-card" data-country="spain">
                    <div class="country-header">
                        <i class="fas fa-map-marker-alt country-icon"></i>
                        <h3 class="country-name">Spain</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Madrid</span>
                        <span class="city-item">Barcelona</span>
                        <span class="city-item">Valencia</span>
                        <span class="city-item">Seville</span>
                        <span class="city-item">Bilbao</span>
                        <span class="city-item">Malaga</span>
                    </div>
                </div>
            </div>

            <!-- Italy -->
            <div class="col-lg-6 col-12">
                <div class="country-card" data-country="italy">
                    <div class="country-header">
                        <i class="fas fa-map-marker-alt country-icon"></i>
                        <h3 class="country-name">Italy</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Rome</span>
                        <span class="city-item">Milan</span>
                        <span class="city-item">Florence</span>
                        <span class="city-item">Venice</span>
                        <span class="city-item">Naples</span>
                        <span class="city-item">Turin</span>
                    </div>
                </div>
            </div>

            <!-- Switzerland -->
            <div class="col-lg-6 col-12">
                <div class="country-card" data-country="switzerland">
                    <div class="country-header">
                        <i class="fas fa-map-marker-alt country-icon"></i>
                        <h3 class="country-name">Switzerland</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Zurich</span>
                        <span class="city-item">Geneva</span>
                        <span class="city-item">Basel</span>
                        <span class="city-item">Bern</span>
                        <span class="city-item">Lausanne</span>
                    </div>
                </div>
            </div>

            <!-- Ireland -->
            <div class="col-lg-6 col-12">
                <div class="country-card" data-country="ireland">
                    <div class="country-header">
                        <i class="fas fa-map-marker-alt country-icon"></i>
                        <h3 class="country-name">Ireland</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Dublin</span>
                        <span class="city-item">Cork</span>
                        <span class="city-item">Galway</span>
                        <span class="city-item">Limerick</span>
                    </div>
                </div>
            </div>

            <!-- Belgium -->
            <div class="col-lg-6 col-12">
                <div class="country-card" data-country="belgium">
                    <div class="country-header">
                        <i class="fas fa-map-marker-alt country-icon"></i>
                        <h3 class="country-name">Belgium</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Brussels</span>
                        <span class="city-item">Antwerp</span>
                        <span class="city-item">Ghent</span>
                        <span class="city-item">Bruges</span>
                    </div>
                </div>
            </div>

            <!-- Sweden -->
            <div class="col-lg-6 col-12">
                <div class="country-card" data-country="sweden">
                    <div class="country-header">
                        <i class="fas fa-map-marker-alt country-icon"></i>
                        <h3 class="country-name">Sweden</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Stockholm</span>
                        <span class="city-item">Gothenburg</span>
                        <span class="city-item">Malmö</span>
                        <span class="city-item">Uppsala</span>
                    </div>
                </div>
            </div>

            <!-- Denmark -->
            <div class="col-lg-6 col-12">
                <div class="country-card" data-country="denmark">
                    <div class="country-header">
                        <i class="fas fa-map-marker-alt country-icon"></i>
                        <h3 class="country-name">Denmark</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Copenhagen</span>
                        <span class="city-item">Aarhus</span>
                        <span class="city-item">Odense</span>
                        <span class="city-item">Aalborg</span>
                    </div>
                </div>
            </div>

            <!-- Norway -->
            <div class="col-lg-6 col-12">
                <div class="country-card" data-country="norway">
                    <div class="country-header">
                        <i class="fas fa-map-marker-alt country-icon"></i>
                        <h3 class="country-name">Norway</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Oslo</span>
                        <span class="city-item">Bergen</span>
                        <span class="city-item">Trondheim</span>
                        <span class="city-item">Stavanger</span>
                    </div>
                </div>
            </div>

            <!-- Austria -->
            <div class="col-lg-6 col-12">
                <div class="country-card" data-country="austria">
                    <div class="country-header">
                        <i class="fas fa-map-marker-alt country-icon"></i>
                        <h3 class="country-name">Austria</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Vienna</span>
                        <span class="city-item">Salzburg</span>
                        <span class="city-item">Innsbruck</span>
                        <span class="city-item">Graz</span>
                    </div>
                </div>
            </div>

            <!-- Poland -->
            <div class="col-lg-6 col-12">
                <div class="country-card" data-country="poland">
                    <div class="country-header">
                        <i class="fas fa-map-marker-alt country-icon"></i>
                        <h3 class="country-name">Poland</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Warsaw</span>
                        <span class="city-item">Krakow</span>
                        <span class="city-item">Wroclaw</span>
                        <span class="city-item">Gdansk</span>
                    </div>
                </div>
            </div>

            <!-- Czech Republic -->
            <div class="col-lg-6 col-12">
                <div class="country-card" data-country="czech-republic">
                    <div class="country-header">
                        <i class="fas fa-map-marker-alt country-icon"></i>
                        <h3 class="country-name">Czech Republic</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Prague</span>
                        <span class="city-item">Brno</span>
                        <span class="city-item">Ostrava</span>
                    </div>
                </div>
            </div>

            <!-- Portugal -->
            <div class="col-lg-6 col-12">
                <div class="country-card" data-country="portugal">
                    <div class="country-header">
                        <i class="fas fa-map-marker-alt country-icon"></i>
                        <h3 class="country-name">Portugal</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Lisbon</span>
                        <span class="city-item">Porto</span>
                        <span class="city-item">Faro</span>
                        <span class="city-item">Coimbra</span>
                    </div>
                </div>
            </div>

            <!-- United Arab Emirates -->
            <div class="col-lg-6 col-12">
                <div class="country-card" data-country="uae">
                    <div class="country-header">
                        <i class="fas fa-map-marker-alt country-icon"></i>
                        <h3 class="country-name">United Arab Emirates</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Dubai</span>
                        <span class="city-item">Abu Dhabi</span>
                        <span class="city-item">Sharjah</span>
                        <span class="city-item">Ajman</span>
                    </div>
                </div>
            </div>

            <!-- South Korea -->
            <div class="col-lg-6 col-12">
                <div class="country-card" data-country="south-korea">
                    <div class="country-header">
                        <i class="fas fa-map-marker-alt country-icon"></i>
                        <h3 class="country-name">South Korea</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Seoul</span>
                        <span class="city-item">Busan</span>
                        <span class="city-item">Incheon</span>
                        <span class="city-item">Daegu</span>
                    </div>
                </div>
            </div>

            <!-- Hong Kong -->
            <div class="col-lg-6 col-12">
                <div class="country-card" data-country="hong-kong">
                    <div class="country-header">
                        <i class="fas fa-map-marker-alt country-icon"></i>
                        <h3 class="country-name">Hong Kong</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Central</span>
                        <span class="city-item">Kowloon</span>
                        <span class="city-item">Tsim Sha Tsui</span>
                        <span class="city-item">Causeway Bay</span>
                    </div>
                </div>
            </div>

            <!-- New Zealand -->
            <div class="col-lg-6 col-12">
                <div class="country-card" data-country="new-zealand">
                    <div class="country-header">
                        <i class="fas fa-map-marker-alt country-icon"></i>
                        <h3 class="country-name">New Zealand</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Auckland</span>
                        <span class="city-item">Wellington</span>
                        <span class="city-item">Christchurch</span>
                        <span class="city-item">Hamilton</span>
                    </div>
                </div>
            </div>

            <!-- Mexico -->
            <div class="col-lg-6 col-12">
                <div class="country-card" data-country="mexico">
                    <div class="country-header">
                        <i class="fas fa-map-marker-alt country-icon"></i>
                        <h3 class="country-name">Mexico</h3>
                        <i class="fas fa-chevron-down toggle-icon"></i>
                    </div>
                    <div class="cities-list">
                        <span class="city-item">Mexico City</span>
                        <span class="city-item">Guadalajara</span>
                        <span class="city-item">Monterrey</span>
                        <span class="city-item">Cancun</span>
                    </div>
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
                <h2 class="section-title">Why Choose Our International Housing</h2>
                <p class="subtitle">Global Solutions for Your Housing Needs</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 col-lg-4 feature-item">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <div class="feature-icon"><i class="fas fa-globe-americas"></i></div>
                        <h3>Worldwide Network</h3>
                    </div>
                    <div class="flip-card-back">
                        <p>Access to premium properties in major cities across 25+ countries</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 feature-item">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <div class="feature-icon"><i class="fas fa-handshake"></i></div>
                        <h3>Local Expertise</h3>
                    </div>
                    <div class="flip-card-back">
                        <p>On-ground support teams familiar with local regulations and customs</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 feature-item">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <div class="feature-icon"><i class="fas fa-home"></i></div>
                        <h3>Fully Furnished</h3>
                    </div>
                    <div class="flip-card-back">
                        <p>Move-in ready accommodations with all essential amenities included</p>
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
                        <p>Short-term and long-term options to match your assignment duration</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 feature-item">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <div class="feature-icon"><i class="fas fa-language"></i></div>
                        <h3>Multilingual Support</h3>
                    </div>
                    <div class="flip-card-back">
                        <p>Customer service available in multiple languages for seamless communication</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-4 feature-item">
                <div class="flip-card-inner">
                    <div class="flip-card-front">
                        <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                        <h3>Secure & Compliant</h3>
                    </div>
                    <div class="flip-card-back">
                        <p>All properties meet international safety standards and local regulations</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="services-section" id="services">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">International Housing Services</h2>
                <p class="section-subtitle">Comprehensive Support for Global Relocations</p>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6">
                <div class="service-card">
                    <h4><i class="fas fa-briefcase"></i> Corporate Relocations</h4>
                    <p>Seamless housing solutions for employees on international assignments, including expatriate packages and executive accommodations</p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="service-card">
                    <h4><i class="fas fa-plane-departure"></i> Extended Business Travel</h4>
                    <p>Comfortable long-term stays for business travelers requiring accommodations beyond traditional hotels</p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="service-card">
                    <h4><i class="fas fa-graduation-cap"></i> Academic Housing</h4>
                    <p>Housing for international students, visiting professors, and academic exchange programs</p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="service-card">
                    <h4><i class="fas fa-users"></i> Project Teams</h4>
                    <p>Group accommodations for international project teams and consultants working abroad</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Banner -->
<section class="cta-banner">
    <div class="container">
        <h2>Ready to Expand Globally?</h2>
        <p>Let us simplify your international housing needs. Whether you're relocating employees, traveling for business, or embarking on a new adventure, we're here to provide comfortable accommodations worldwide.</p>
        <a href="#contact" class="cta-btn">Get Started Today</a>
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
    // Country card toggle functionality
    document.querySelectorAll('.country-header').forEach(header => {
        header.addEventListener('click', () => {
            const countryCard = header.parentElement;
            const isActive = countryCard.classList.contains('active');
            
            // Close all other cards
            document.querySelectorAll('.country-card').forEach(card => {
                card.classList.remove('active');
            });
            
            // Toggle current card
            if (!isActive) {
                countryCard.classList.add('active');
            }
        });
    });

    // Search functionality
    const searchInput = document.getElementById('searchInput');
    const countryCards = document.querySelectorAll('.country-card');

    searchInput.addEventListener('input', (e) => {
        const searchTerm = e.target.value.toLowerCase().trim();
        
        countryCards.forEach(card => {
            const countryName = card.querySelector('.country-name').textContent.toLowerCase();
            const cities = Array.from(card.querySelectorAll('.city-item'))
                .map(city => city.textContent.toLowerCase());
            
            const countryMatch = countryName.includes(searchTerm);
            const cityMatch = cities.some(city => city.includes(searchTerm));
            
            if (searchTerm === '' || countryMatch || cityMatch) {
                card.style.display = '';
                
                // If searching for a city, expand the matching country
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
            document.querySelectorAll('.country-card').forEach(card => {
                card.classList.remove('active');
            });
        }
    });

    // Form submission
    document.querySelector('.corporate-form').addEventListener('submit', (e) => {
        e.preventDefault();
        alert('Thank you for contacting us! We will respond to your international housing inquiry as soon as possible.');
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