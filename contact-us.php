<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Streamlined Stay Solutions</title>
    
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
                        url('https://images.unsplash.com/photo-1423666639041-f56000c27a9a?w=1600') no-repeat center center/cover;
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

        /* Get in Touch Section */
        .get-in-touch-section {
            padding: 80px 0;
            background-color: #fff;
        }

        .intro-box {
            background: var(--light);
            padding: 50px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.4s ease;
            animation: pulse 4s ease-in-out infinite;
            margin-bottom: 60px;
        }

        .intro-box:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 50px rgba(43, 55, 106, 0.2);
            animation: none;
        }

        .intro-box p {
            font-size: 1.2rem;
            line-height: 2;
            color: #556799;
            text-align: center;
            margin: 0;
        }

        /* Contact Info Cards */
        .contact-info-cards {
            padding: 60px 0;
            background-color: #faf9f5;
        }

        .info-card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            margin-bottom: 25px;
            text-align: center;
            height: 100%;
            animation: shimmer 4s ease-in-out infinite;
        }

        .info-card:nth-child(1) { animation-delay: 0s; }
        .info-card:nth-child(2) { animation-delay: 0.5s; }
        .info-card:nth-child(3) { animation-delay: 1s; }

        .info-card:hover {
            transform: translateY(-15px) scale(1.03);
            box-shadow: 0 20px 45px rgba(43, 55, 106, 0.2);
            animation: none;
        }

        .info-card i {
            font-size: 3.5rem;
            color: #2b376a;
            margin-bottom: 20px;
            transition: all 0.4s ease;
            animation: pulse 3s ease-in-out infinite;
        }

        .info-card:hover i {
            transform: scale(1.2) rotate(360deg);
            animation: none;
        }

        .info-card h3 {
            color: #2b376a;
            font-weight: 700;
            font-size: 1.5rem;
            margin-bottom: 15px;
        }

        .info-card p {
            color: #556799;
            font-size: 1.1rem;
            margin: 0;
            line-height: 1.8;
        }

        .info-card a {
            color: #2b376a;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .info-card a:hover {
            transform: translateX(5px);
            color: #556799;
        }

        /* Social Media Section */
        .social-section {
            padding: 60px 0;
            background-color: #fff;
        }

        .social-links {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
        }

        .social-link {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #2b376a 0%, #556799 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            box-shadow: 0 5px 20px rgba(43, 55, 106, 0.3);
            animation: float 4s ease-in-out infinite;
        }

        .social-link:nth-child(1) { animation-delay: 0s; }
        .social-link:nth-child(2) { animation-delay: 0.5s; }

        .social-link:hover {
            transform: scale(1.2) rotate(360deg);
            box-shadow: 0 10px 35px rgba(43, 55, 106, 0.5);
            color: white;
        }

        /* Contact Form Section */
        .contact-form-section {
            padding: 80px 0;
            background-color: #e6e3d8;
        }

        .form-container {
            background: white;
            padding: 50px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            animation: float 6s ease-in-out infinite;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            color: #2b376a;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 1rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            font-family: "Montserrat", sans-serif;
            transition: all 0.3s ease;
            background: #fafafa;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: #2b376a;
            outline: none;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(43, 55, 106, 0.2);
            background: white;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 150px;
        }

        .submit-btn {
            background: linear-gradient(135deg, #2b376a 0%, #556799 100%);
            color: white;
            border: none;
            padding: 15px 50px;
            font-size: 1.1rem;
            font-weight: 700;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 5px 20px rgba(43, 55, 106, 0.3);
            animation: pulse 3s ease-in-out infinite;
            width: 100%;
        }

        .submit-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 15px 40px rgba(43, 55, 106, 0.5);
            animation: none;
        }

        .required {
            color: #e74c3c;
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
            margin-bottom: 0;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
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

            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .form-container {
                padding: 30px 20px;
            }

            .intro-box {
                padding: 30px 20px;
            }

            .info-card {
                padding: 30px 20px;
            }

            .social-link {
                width: 70px;
                height: 70px;
                font-size: 1.8rem;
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

            .intro-box p {
                font-size: 1.05rem;
            }

            .info-card h3 {
                font-size: 1.3rem;
            }

            .info-card p {
                font-size: 1rem;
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
            <h1 class="hero-title">Contact Us</h1>
            <p class="hero-subtitle">Get in Touch with Streamlined Stay Solutions</p>
        </div>
    </div>
</section>

<!-- Get in Touch Section -->
<section class="get-in-touch-section" id="get-in-touch">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">Get in Touch</h2>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="intro-box">
                    <p>Have questions or interested in our services? Reach out to our approachable team. We're here to assist you every step of the way.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Info Cards -->
<section class="contact-info-cards">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="info-card">
                    <i class="fas fa-phone-alt"></i>
                    <h3>Call Us</h3>
                    <p><a href="tel:+18778732699">(877) 873-2699</a></p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="info-card">
                    <i class="fas fa-envelope"></i>
                    <h3>Email Us</h3>
                    <p><a href="mailto:housing@streamlinedstays.com">housing@streamlinedstays.com</a></p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="info-card">
                    <i class="fas fa-clock"></i>
                    <h3>Office Hours</h3>
                    <p>Available 24/7 for emergency lodging needs</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form Section -->
<section class="contact-form-section" id="contact-form">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">Send Us a Message</h2>
                <p class="section-subtitle">Fill out the form below and we'll get back to you as soon as possible</p>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="form-container">
                    <form class="contact-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="firstName">First Name <span class="required">*</span></label>
                                <input type="text" id="firstName" name="firstName" required>
                            </div>
                            <div class="form-group">
                                <label for="lastName">Last Name <span class="required">*</span></label>
                                <input type="text" id="lastName" name="lastName" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <input type="tel" id="phone" name="phone">
                        </div>
                        <div class="form-group">
                            <label for="email">Email <span class="required">*</span></label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea id="message" name="message" rows="6"></textarea>
                        </div>
                        <button type="submit" class="submit-btn">Send Now</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Social Media Section -->
<section class="social-section" id="social">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">Visit Us</h2>
                <p class="section-subtitle">Connect with us on social media</p>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="social-links">
                    <a href="https://www.instagram.com/streamlinedstays/" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="https://www.linkedin.com/company/streamlined-stay-solutions/" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="LinkedIn">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Banner -->
<section class="cta-banner">
    <div class="container">
        <h2>Ready to Work Together?</h2>
        <p>Let Streamlined Stay Solutions handle all your corporate housing and emergency lodging needs. Our dedicated team is standing by to provide you with exceptional service and comfortable accommodations.</p>
    </div>
</section>

<!-- Footer -->
<?php include 'footer.php';?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Form submission
    document.querySelector('.contact-form').addEventListener('submit', (e) => {
        e.preventDefault();
        
        // Get form data
        const formData = {
            firstName: document.getElementById('firstName').value,
            lastName: document.getElementById('lastName').value,
            phone: document.getElementById('phone').value,
            email: document.getElementById('email').value,
            message: document.getElementById('message').value
        };
        
        // Here you would normally send the data to your server
        console.log('Form submitted:', formData);
        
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
</script>

</body>
</html>