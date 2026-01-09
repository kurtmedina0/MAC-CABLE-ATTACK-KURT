<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meet The Team | Streamlined Stay Solutions</title>
    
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

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes float {
            0%, 100% { 
                transform: translateY(0px);
            }
            50% { 
                transform: translateY(-15px);
            }
        }

        @keyframes pulse {
            0%, 100% { 
                transform: scale(1);
            }
            50% { 
                transform: scale(1.05);
            }
        }

        /* Hero Section */
        .hero {
            position: relative;
            background: linear-gradient(rgba(43, 55, 106, 0), rgba(43, 55, 106, 1)),
                        url('https://images.unsplash.com/photo-1556565681-306458ef93cd?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=1170') no-repeat center center/cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            margin-top: 0;
            overflow: hidden;
        }

        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(180deg, rgba(43, 55, 106, 0.9) 0%, rgba(85, 103, 153, 0.85) 100%);
            z-index: 1;
        }

        .hero .container {
            position: relative;
            z-index: 2;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-content {
            text-align: center;
            max-width: 900px;
            margin: 0 auto;
            padding: 0 20px;
            animation: fadeInUp 1s ease-out;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .hero-title {
            font-size: 4rem;
            font-weight: 800;
            margin: 0 auto 25px;
            line-height: 1.2;
            letter-spacing: -1px;
            color: white;
            text-align: center;
            width: 100%;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            font-weight: 400;
            letter-spacing: 0.3px;
            max-width: 700px;
            margin: 0 auto 40px;
            line-height: 1.8;
            opacity: 0.95;
            color: white;
            text-align: center;
        }

        .hero-cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            width: 100%;
        }

        .hero-btn {
            padding: 16px 40px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            display: inline-block;
            border: none;
            cursor: pointer;
        }

        .hero-btn-primary {
            background: white;
            color: #2b376a;
        }

        .hero-btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            color: #2b376a;
            background: white;
        }

        /* Team Grid Section */
        .team-grid-section {
            padding: 100px 0;
            background: linear-gradient(rgba(250, 249, 245, 0.97), rgba(250, 249, 245, 0.97)),
                        url('https://images.unsplash.com/photo-1497366216548-37526070297c?ixlib=rb-4.0.3&auto=format&fit=crop&w=2069&q=80') no-repeat center center/cover;
            background-attachment: fixed;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 40px;
            margin-top: 60px;
        }

        .team-member-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.12);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            animation: fadeInUp 0.8s ease-out backwards;
            border-top: 5px solid #2b376a;
        }

        .team-member-card:nth-child(1) { animation-delay: 0.1s; }
        .team-member-card:nth-child(2) { animation-delay: 0.15s; }
        .team-member-card:nth-child(3) { animation-delay: 0.2s; }
        .team-member-card:nth-child(4) { animation-delay: 0.25s; }
        .team-member-card:nth-child(5) { animation-delay: 0.3s; }
        .team-member-card:nth-child(6) { animation-delay: 0.35s; }
        .team-member-card:nth-child(7) { animation-delay: 0.4s; }
        .team-member-card:nth-child(8) { animation-delay: 0.45s; }
        .team-member-card:nth-child(9) { animation-delay: 0.5s; }
        .team-member-card:nth-child(10) { animation-delay: 0.55s; }
        .team-member-card:nth-child(11) { animation-delay: 0.6s; }
        .team-member-card:nth-child(12) { animation-delay: 0.65s; }
        .team-member-card:nth-child(13) { animation-delay: 0.7s; }
        .team-member-card:nth-child(14) { animation-delay: 0.75s; }
        .team-member-card:nth-child(15) { animation-delay: 0.8s; }

/* Option 3: Subtle tilt effect */
.team-member-card:hover {
    transform: translateY(-8px) rotateY(5deg);
    box-shadow: 0 20px 45px rgba(43, 55, 106, 0.2);
}

        .team-member-image {
            width: 100%;
            height: 350px;
            object-fit: cover;
            display: block;
            transition: transform 0.4s ease;
        }


        .team-member-info {
            padding: 30px 25px;
            text-align: center;
        }

        .team-member-name {
            color: #2b376a;
            font-size: 1.5rem;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .team-member-position {
            color: #556799;
            font-size: 1rem;
            line-height: 1.5;
            font-weight: 500;
        }

        /* CTA Section */
        .cta-section {
            padding: 100px 0;
            background: linear-gradient(135deg, #2b376a 0%, #556799 100%);
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 800px;
            height: 800px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            transform: translate(-50%, -50%);
            animation: pulse 6s ease-in-out infinite;
        }

        .cta-content {
            position: relative;
            z-index: 2;
        }

        .cta-section h2 {
            font-size: 3rem;
            margin-bottom: 25px;
            font-weight: 800;
        }

        .cta-section p {
            font-size: 1.3rem;
            margin-bottom: 40px;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }

        .cta-btn {
            background: white;
            color: #2b376a;
            padding: 20px 60px;
            border-radius: 50px;
            font-size: 1.2rem;
            font-weight: 700;
            display: inline-block;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }

        .cta-btn:hover {
            transform: scale(1.15);
            box-shadow: 0 15px 45px rgba(0,0,0,0.4);
            color: #2b376a;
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

        /* Mobile Responsiveness */
        @media (max-width: 991px) {
            .hero {
                min-height: 100vh;
            }
            
            .hero-title {
                font-size: 3rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }

            .section-title {
                font-size: 2.2rem;
            }

            .section-subtitle {
                font-size: 1rem;
                padding: 0 15px;
            }

            .team-grid {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 30px;
            }

            .cta-section h2 {
                font-size: 2.2rem;
            }

            .cta-section p {
                font-size: 1.1rem;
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

        @media (max-width: 768px) {
            .hero {
                min-height: 100vh;
            }
            
            .hero-title {
                font-size: 2.5rem;
                letter-spacing: -1px;
            }
            
            .hero-subtitle {
                font-size: 1rem;
            }

            .section-title {
                font-size: 1.9rem;
            }

            .team-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .team-member-image {
                height: 300px;
            }

            .team-member-info {
                padding: 25px 20px;
            }

            .team-member-name {
                font-size: 1.3rem;
            }

            .team-member-position {
                font-size: 0.95rem;
            }

            .cta-section h2 {
                font-size: 2rem;
            }

            .cta-section p {
                font-size: 1.05rem;
                padding: 0 15px;
            }

            .cta-btn {
                padding: 18px 50px;
                font-size: 1.1rem;
            }

            .footer-logos img {
                height: 50px;
            }
        }

        @media (max-width: 480px) {
            .hero {
                min-height: 100vh;
            }

            .hero-title {
                font-size: 2rem;
            }
            
            .hero-subtitle {
                font-size: 0.95rem;
            }

            .section-title {
                font-size: 1.6rem;
            }

            .section-subtitle {
                font-size: 0.95rem;
            }

            .team-member-image {
                height: 280px;
            }

            .cta-section h2 {
                font-size: 1.8rem;
            }

            .cta-btn {
                padding: 16px 40px;
                font-size: 1rem;
            }

            .hero-btn {
                padding: 16px 35px;
                font-size: 1rem;
            }

            .footer-logos {
                flex-direction: column;
                gap: 15px;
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
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">MEET THE TEAM</h1>
            <p class="hero-subtitle">The passionate professionals behind Streamlined Stay Solutions, dedicated to delivering exceptional housing experiences across America.</p>
            <div class="hero-cta-buttons">
                <a href="#team" class="hero-btn hero-btn-primary">Meet Our Team</a>
            </div>
        </div>
    </div>
</section>

<!-- Team Grid Section -->
<section class="team-grid-section" id="team">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">Our Leadership & Team</h2>
                <p class="section-subtitle">Get to know the dedicated individuals who make excellence happen every day</p>
            </div>
        </div>
        
        <div class="team-grid">
            <!-- Team Member 1 -->
            <div class="team-member-card">
                <img src="https://streamlinedstays.com/wp-content/uploads/2025/01/IMG_0434.jpeg" alt="Kwaku Akom KP" class="team-member-image">
                <div class="team-member-info">
                    <h3 class="team-member-name">Kwaku Akom "KP"</h3>
                    <p class="team-member-position">CEO</p>
                </div>
            </div>

            <!-- Team Member 2 -->
            <div class="team-member-card">
                <img src="https://streamlinedstays.com/wp-content/uploads/2025/01/IMG_8091.jpg" alt="Jeizreel Cinena" class="team-member-image">
                <div class="team-member-info">
                    <h3 class="team-member-name">Jeizreel Cinena</h3>
                    <p class="team-member-position">President</p>
                </div>
            </div>

            <!-- Team Member 3 -->
            <div class="team-member-card">
                <img src="https://streamlinedstays.com/wp-content/uploads/2025/01/IMG_0434.jpg" alt="Mary Rose Fabia" class="team-member-image">
                <div class="team-member-info">
                    <h3 class="team-member-name">Mary Rose Fabia</h3>
                    <p class="team-member-position">Chief Financial Officer (CFO)</p>
                </div>
            </div>

            <!-- Team Member 4 -->
            <div class="team-member-card">
                <img src="https://streamlinedstays.com/wp-content/uploads/2025/01/IMG_04341.jpg" alt="Nechole Arianne Alberto" class="team-member-image">
                <div class="team-member-info">
                    <h3 class="team-member-name">Nechole Arianne Alberto</h3>
                    <p class="team-member-position">Director of Hotel and Reservations Coordination</p>
                </div>
            </div>

            <!-- Team Member 5 -->
            <div class="team-member-card">
                <img src="https://streamlinedstays.com/wp-content/uploads/2025/01/IMG_1155.jpeg" alt="Jay Paul Magsino" class="team-member-image">
                <div class="team-member-info">
                    <h3 class="team-member-name">Jay Paul Magsino</h3>
                    <p class="team-member-position">Relocation Specialist</p>
                </div>
            </div>

            <!-- Team Member 6 -->
            <div class="team-member-card">
                <img src="https://streamlinedstays.com/wp-content/uploads/2025/01/IMG_48291.jpg" alt="Edilbert Agdon" class="team-member-image">
                <div class="team-member-info">
                    <h3 class="team-member-name">Edilbert Agdon</h3>
                    <p class="team-member-position">Relocation Specialist</p>
                </div>
            </div>

            <!-- Team Member 7 -->
            <div class="team-member-card">
                <img src="https://streamlinedstays.com/wp-content/uploads/2025/01/IMG_0996.jpg" alt="Cherie Dan Magsino" class="team-member-image">
                <div class="team-member-info">
                    <h3 class="team-member-name">Cherie Dan Magsino</h3>
                    <p class="team-member-position">Director of Human Resources</p>
                </div>
            </div>

            <!-- Team Member 8 -->
            <div class="team-member-card">
                <img src="https://streamlinedstays.com/wp-content/uploads/2025/01/IMG_0982.jpg" alt="Kevin Jayson King" class="team-member-image">
                <div class="team-member-info">
                    <h3 class="team-member-name">Kevin Jayson King</h3>
                    <p class="team-member-position">Client Relations Manager</p>
                </div>
            </div>

            <!-- Team Member 9 -->
            <div class="team-member-card">
                <img src="https://streamlinedstays.com/wp-content/uploads/2025/01/IMG_04342.jpg" alt="Dionne Tweneboah" class="team-member-image">
                <div class="team-member-info">
                    <h3 class="team-member-name">Dionne Tweneboah</h3>
                    <p class="team-member-position">Chief Legal Officer</p>
                </div>
            </div>

            <!-- Team Member 10 -->
            <div class="team-member-card">
                <img src="https://streamlinedstays.com/wp-content/uploads/2025/01/IMG_1151.jpeg" alt="Andrew Tañagras" class="team-member-image">
                <div class="team-member-info">
                    <h3 class="team-member-name">Andrew Tañagras</h3>
                    <p class="team-member-position">Relocation Specialist</p>
                </div>
            </div>

            <!-- Team Member 11 -->
            <div class="team-member-card">
                <img src="https://streamlinedstays.com/wp-content/uploads/2025/01/james-m.jpg" alt="James Magallanes" class="team-member-image">
                <div class="team-member-info">
                    <h3 class="team-member-name">James Magallanes</h3>
                    <p class="team-member-position">Head of Technical Services</p>
                </div>
            </div>

            <!-- Team Member 12 -->
            <div class="team-member-card">
                <img src="https://streamlinedstays.com/wp-content/uploads/2025/03/angelica-peredo.jpg" alt="Angelica Ann Peredo" class="team-member-image">
                <div class="team-member-info">
                    <h3 class="team-member-name">Angelica Ann Peredo</h3>
                    <p class="team-member-position">Director of Government Contracts & Compliance</p>
                </div>
            </div>

            <!-- Team Member 13 -->
            <div class="team-member-card">
                <img src="https://streamlinedstays.com/wp-content/uploads/2025/04/tristan-del-rosario.jpg" alt="Tristan Del Rosario" class="team-member-image">
                <div class="team-member-info">
                    <h3 class="team-member-name">Tristan Del Rosario</h3>
                    <p class="team-member-position">Proposal Manager</p>
                </div>
            </div>

            <!-- Team Member 14 -->
            <div class="team-member-card">
                <img src="https://streamlinedstays.com/wp-content/uploads/2025/07/laura-goldberg.jpg" alt="Laura Goldberg" class="team-member-image">
                <div class="team-member-info">
                    <h3 class="team-member-name">Laura Goldberg</h3>
                    <p class="team-member-position">Director of Sales</p>
                </div>
            </div>

            <!-- Team Member 15 -->
            <div class="team-member-card">
                <img src="https://streamlinedstays.com/wp-content/uploads/2025/07/baby-ross-balasbas.jpg" alt="Baby Ross Balasbas" class="team-member-image">
                <div class="team-member-info">
                    <h3 class="team-member-name">Baby Ross Balasbas</h3>
                    <p class="team-member-position">Executive Assistant</p>
                </div>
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

    // Intersection Observer for scroll animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -100px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Observe sections for fade-in effects (excluding hero)
    document.querySelectorAll('section:not(.hero)').forEach(section => {
        section.style.opacity = '0';
        section.style.transform = 'translateY(30px)';
        section.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
        observer.observe(section);
    });
</script>

</body>
</html>