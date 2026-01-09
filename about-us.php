<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Streamlined Stay Solutions</title>
    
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



        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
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

     

        @keyframes rotate {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-100px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes parallaxFloat {
            0%, 100% {
                transform: translateY(0) translateX(0);
            }
            25% {
                transform: translateY(-20px) translateX(10px);
            }
            50% {
                transform: translateY(-10px) translateX(-10px);
            }
            75% {
                transform: translateY(-30px) translateX(5px);
            }
        }
/* Simple Clean Hero Section */
/* Simple Clean Hero Section */
.hero {
    position: relative;
    background: linear-gradient(rgba(43, 55, 106, 0), rgba(43, 55, 106, 1)),url('https://images.unsplash.com/photo-1503174971373-b1f69850bded?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&q=80&w=2113') no-repeat center center/cover;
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

.hero-badge {
    display: inline-block;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    padding: 10px 28px;
    border-radius: 50px;
    font-size: 0.9rem;
    font-weight: 600;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    margin-bottom: 25px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: white;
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

.hero-title-accent {
    color: white;
    display: block;
    margin-top: 10px;
    text-align: center;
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

.hero-btn-secondary {
    background: transparent;
    color: white;
    border: 2px solid white;
}

.hero-btn-secondary:hover {
    background: white;
    color: #2b376a;
    border-color: white;
    transform: translateY(-3px);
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
}

@media (max-width: 768px) {
    .hero {
        min-height: 100vh;
    }
    
    .hero-title {
        font-size: 2.5rem;
    }
    
    .hero-subtitle {
        font-size: 1rem;
    }
    
    .hero-badge {
        font-size: 0.85rem;
        padding: 8px 24px;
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
    
    .hero-btn {
        padding: 14px 35px;
        font-size: 0.95rem;
    }
    
    .hero-cta-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .hero-btn {
        width: 100%;
        max-width: 280px;
    }
}

        /* Story Section */
        .story-section {
            padding: 100px 0;
            background: linear-gradient(rgba(255, 255, 255, 0.95), rgba(255, 255, 255, 0.95)),
                        url('https://images.unsplash.com/photo-1582407947304-fd86f028f716?ixlib=rb-4.0.3&auto=format&fit=crop&w=1896&q=80') no-repeat center center/cover;
            background-attachment: fixed;
            position: relative;
            overflow: hidden;
        }

        .story-section::before {
            content: '';
            position: absolute;
            top: 0;
            right: -200px;
            width: 600px;
            height: 600px;
            background: linear-gradient(135deg, rgba(43, 55, 106, 0.05) 0%, transparent 100%);
            border-radius: 50%;
            animation: float 8s ease-in-out infinite;
        }

        .story-content {
            background: rgba(250, 249, 245, 0.98);
            padding: 60px;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
            position: relative;
            z-index: 2;
            animation: shimmer 5s ease-in-out infinite;
            backdrop-filter: blur(10px);
        }

        .story-content h2 {
            color: #2b376a;
            font-size: 2.5rem;
            margin-bottom: 30px;
            font-weight: 800;
        }

        .story-content p {
            font-size: 1.2rem;
            line-height: 2;
            color: #556799;
            margin-bottom: 25px;
        }

        .story-highlight {
            background: linear-gradient(135deg, #2b376a 0%, #556799 100%);
            color: white;
            padding: 40px;
            border-radius: 15px;
            margin-top: 40px;
            text-align: center;
            animation: pulse 4s ease-in-out infinite;
        }

        .story-highlight h3 {
            font-size: 1.8rem;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .story-highlight p {
            color: white;
            margin: 0;
            font-size: 1.15rem;
        }

        /* Mission Section */
        .mission-section {
            padding: 100px 0;
            background: linear-gradient(135deg, #2b376a 0%, #556799 100%);
            color: white;
            position: relative;
            overflow: hidden;
        }

        .mission-section::before {
            content: '';
            position: absolute;
            bottom: -100px;
            left: -100px;
            width: 500px;
            height: 500px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            animation: float 10s ease-in-out infinite;
        }

        .mission-content {
            position: relative;
            z-index: 2;
        }

        .mission-box {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 50px;
            border-radius: 20px;
            border: 2px solid rgba(255, 255, 255, 0.2);
            transition: all 0.4s ease;

        }

        .mission-box:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
        }

        .mission-box h2 {
            font-size: 2.8rem;
            margin-bottom: 30px;
            font-weight: 800;
        }

        .mission-box p {
            font-size: 1.3rem;
            line-height: 2;
            margin: 0;
        }

        .mission-icon {
            font-size: 4rem;
            margin-bottom: 30px;
            display: inline-block;
            animation: rotate 20s linear infinite;
        }

        /* Values Section - FIXED */
        .values-section {
            padding: 100px 0;
            background: linear-gradient(rgba(250, 249, 245, 0.97), rgba(250, 249, 245, 0.97)),
                        url('https://images.unsplash.com/photo-1497366216548-37526070297c?ixlib=rb-4.0.3&auto=format&fit=crop&w=2069&q=80') no-repeat center center/cover;
            background-attachment: fixed;
        }

        .value-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 45px 35px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.12);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            margin-bottom: 30px;
            height: 100%;

            backdrop-filter: blur(10px);
        }


        .value-card:hover {
            transform: translateY(-15px) scale(1.03);
            box-shadow: 0 25px 50px rgba(43, 55, 106, 0.2);
            border-top-width: 10px;
        }

        .value-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #2b376a 0%, #556799 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 25px;
            transition: all 0.4s ease;
        }

        .value-card:hover .value-icon {
            transform: rotate(360deg) scale(1.1);
        }

        .value-card h3 {
            color: #2b376a;
            font-size: 1.6rem;
            margin-bottom: 20px;
            font-weight: 700;
            text-align: center;
        }

        .value-card p {
            color: #556799;
            font-size: 1.1rem;
            line-height: 1.8;
            text-align: center;
            margin: 0;
        }

        /* Locations Section */
        .locations-section {
            padding: 100px 0;
            background: linear-gradient(rgba(255, 255, 255, 0.95), rgba(255, 255, 255, 0.95)),
                        url('https://images.unsplash.com/photo-1449844908441-8829872d2607?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80') no-repeat center center/cover;
            background-attachment: fixed;
        }

        .location-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .location-card {
            position: relative;
            background: linear-gradient(135deg, #2b376a 0%, #556799 100%);
            padding: 50px 30px;
            border-radius: 20px;
            text-align: center;
            color: white;
            overflow: hidden;
            transition: all 0.4s ease;

        }



        .location-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            transition: all 0.6s ease;
        }

        .location-card:hover::before {
            top: -100%;
            right: -100%;
        }

        .location-card:hover {
            transform: translateY(-15px) scale(1.05);
            box-shadow: 0 25px 50px rgba(43, 55, 106, 0.4);
        }

        .location-icon {
            font-size: 3.5rem;
            margin-bottom: 20px;
            display: inline-block;
            animation: float 4s ease-in-out infinite;
        }

        .location-card:nth-child(2) .location-icon {
            animation-delay: 0.5s;
        }

        .location-card:nth-child(3) .location-icon {
            animation-delay: 1s;
        }

        .location-card h3 {
            font-size: 1.8rem;
            margin-bottom: 15px;
            font-weight: 700;
            position: relative;
            z-index: 2;
        }

        .location-card p {
            font-size: 1.1rem;
            line-height: 1.7;
            margin: 0;
            position: relative;
            z-index: 2;
        }

        /* Team Section */
        .team-section {
            padding: 100px 0;
            background: linear-gradient(rgba(250, 249, 245, 0.95), rgba(250, 249, 245, 0.95)),
                        url('https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80') no-repeat center center/cover;
            background-attachment: fixed;
        }

        .team-intro {
            max-width: 900px;
            margin: 0 auto 60px;
            text-align: center;

        }

        .team-intro p {
            font-size: 1.2rem;
            color: #556799;
            line-height: 1.9;
        }

        .team-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            margin-top: 60px;
        }

        .stat-box {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px 30px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.12);
            transition: all 0.4s ease;

            backdrop-filter: blur(10px);
        }


        .stat-box:hover {
            transform: translateY(-10px) scale(1.05);
            box-shadow: 0 20px 45px rgba(43, 55, 106, 0.2);
            animation: none;
        }

        .stat-number {
            font-size: 3.5rem;
            font-weight: 900;
            color: #2b376a;
            margin-bottom: 10px;
            display: block;
        }

        .stat-label {
            font-size: 1.1rem;
            color: #556799;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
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
            animation: pulse 3s ease-in-out infinite;
        }

        .cta-btn:hover {
            transform: scale(1.15);
            box-shadow: 0 15px 45px rgba(0,0,0,0.4);
            color: #2b376a;
            animation: none;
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
                min-height: 70vh;
                align-items: center;
            }
            
            .hero-title {
                font-size: 3rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }

            .hero-badge {
                font-size: 0.85rem;
                padding: 10px 25px;
            }

            .section-title {
                font-size: 2.2rem;
            }

            .section-subtitle {
                font-size: 1rem;
                padding: 0 15px;
            }

            .story-content {
                padding: 40px 30px;
            }

            .story-content h2 {
                font-size: 2rem;
            }

            .story-content p {
                font-size: 1.05rem;
            }

            .mission-box {
                padding: 40px 30px;
            }

            .mission-box h2 {
                font-size: 2.2rem;
            }

            .mission-box p {
                font-size: 1.1rem;
            }

            .location-grid {
                grid-template-columns: 1fr;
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

            .team-stats {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            }

            .stat-number {
                font-size: 2.5rem;
            }

            .stat-label {
                font-size: 0.95rem;
            }

            .cta-section h2 {
                font-size: 2.2rem;
            }

            .cta-section p {
                font-size: 1.1rem;
            }

            .hero-cta-buttons {
                flex-direction: column;
                align-items: center;
            }

            .hero-btn {
                width: 100%;
                max-width: 300px;
            }
        }

        @media (max-width: 768px) {
            .hero {
                min-height: 60vh;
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

            .story-content {
                padding: 35px 25px;
            }

            .story-content h2 {
                font-size: 1.8rem;
            }

            .story-content p {
                font-size: 1rem;
                line-height: 1.8;
            }

            .story-highlight h3 {
                font-size: 1.5rem;
            }

            .story-highlight p {
                font-size: 1rem;
            }

            .mission-box {
                padding: 35px 25px;
            }

            .mission-box h2 {
                font-size: 2rem;
            }

            .mission-box p {
                font-size: 1.05rem;
                line-height: 1.8;
            }

            .mission-icon {
                font-size: 3rem;
            }

            .value-card {
                padding: 35px 25px;
            }

            .value-card h3 {
                font-size: 1.4rem;
            }

            .value-card p {
                font-size: 1rem;
            }

            .value-icon {
                width: 70px;
                height: 70px;
                font-size: 1.8rem;
            }

            .location-card {
                padding: 40px 25px;
            }

            .location-card h3 {
                font-size: 1.6rem;
            }

            .location-card p {
                font-size: 1rem;
            }

            .location-icon {
                font-size: 3rem;
            }

            .team-intro p {
                font-size: 1.05rem;
            }

            .team-stats {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .stat-box {
                padding: 30px 25px;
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

            .contact-info h2 {
                font-size: 2rem;
            }

            .contact-details p {
                font-size: 1rem;
            }

            .footer-logos img {
                height: 50px;
            }
        }

        @media (max-width: 480px) {
            .hero {
                min-height: 55vh;
            }

            .hero-title {
                font-size: 2rem;
            }
            
            .hero-subtitle {
                font-size: 0.95rem;
            }

            .hero-badge {
                font-size: 0.75rem;
                padding: 8px 20px;
            }

            .section-title {
                font-size: 1.6rem;
            }

            .section-subtitle {
                font-size: 0.95rem;
            }

            .story-content {
                padding: 30px 20px;
            }

            .story-content h2 {
                font-size: 1.6rem;
            }

            .story-content p {
                font-size: 0.95rem;
            }

            .mission-box {
                padding: 30px 20px;
            }

            .mission-box h2 {
                font-size: 1.8rem;
            }

            .mission-icon {
                font-size: 2.5rem;
            }

            .value-card {
                padding: 30px 20px;
            }

            .value-icon {
                width: 60px;
                height: 60px;
                font-size: 1.5rem;
            }

            .location-card {
                padding: 35px 20px;
            }

            .stat-number {
                font-size: 2.2rem;
            }

            .stat-label {
                font-size: 0.9rem;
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
<!-- Simple Clean Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">

            <h1 class="hero-title">
     ABOUT US
            </h1>
            <p class="hero-subtitle">Delivering exceptional, fully-furnished housing solutions with integrity and excellence since day one.</p>
            <div class="hero-cta-buttons">
                <a href="#contact" class="hero-btn hero-btn-primary">Contact Us</a>
                <a href="#story" class="hero-btn hero-btn-secondary">Learn More</a>
            </div>
        </div>
    </div>
</section>

<!-- Story Section -->
<section class="story-section" id="story">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="story-content">
                    <h2>Our Story</h2>
                    <p>Streamlined Stay Solutions (3S) specializes in delivering seamless and fully furnished housing solutions for insurance relocations, travel nurses, corporate personnel, and beyond. We understand that finding the right accommodation during life's transitions can be challenging, which is why we're committed to making the process as smooth and stress-free as possible.</p>
                    <p>With years of experience in the housing industry, our team has built a reputation for excellence by putting our clients first. Whether you're relocating for work, recovering from an unexpected event, or seeking temporary housing for any reason, we provide accommodations that feel like home from day one.</p>
                    <p>Our dedication goes beyond just providing a place to stay—we create experiences filled with comfort, convenience, and peace of mind. Every property in our portfolio is carefully selected and maintained to ensure it meets our high standards of quality and livability.</p>
                    
                    <div class="story-highlight">
                        <h3>Experience Comfort and Convenience Like Never Before</h3>
                        <p>We don't just offer housing; we provide a foundation for your next chapter.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission Section -->
<section class="mission-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="mission-content">
                    <div class="mission-box">
                        <div class="mission-icon">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <h2>Our Mission</h2>
                        <p>3S is dedicated to simplifying the process of securing comfortable and fully furnished accommodations for various needs. Our seasoned team is committed to providing exceptional service to both tenants and property owners, ensuring that every interaction is marked by professionalism, transparency, and care.</p>
                        <p style="margin-top: 25px;">We believe that everyone deserves quality housing during times of transition, and we work tirelessly to make that belief a reality through our comprehensive housing solutions.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="values-section">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">Our Core Values</h2>
                <p class="section-subtitle">The principles that guide everything we do</p>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3>Integrity</h3>
                    <p>We operate with transparency, honesty, and fairness in all our dealings with clients, partners, and property owners.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h3>Innovation</h3>
                    <p>We continuously evolve our services and embrace new technologies to provide cutting-edge housing solutions.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>Client-Focused</h3>
                    <p>Your comfort and satisfaction are at the heart of everything we do. We listen, adapt, and deliver solutions tailored to your unique needs.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h3>Excellence</h3>
                    <p>We maintain the highest standards in property quality, service delivery, and customer care to ensure exceptional experiences.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Locations Section -->
<section class="locations-section">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">Our Locations</h2>
                <p class="section-subtitle">Awe-Inspiring Locations and Luxurious Living Across America</p>
            </div>
        </div>
        <div class="location-grid">
            <div class="location-card">
                <div class="location-icon">
                    <i class="fas fa-city"></i>
                </div>
                <h3>Prime Urban Centers</h3>
                <p>Our properties are strategically located in major metropolitan areas, offering easy access to business districts, healthcare facilities, and cultural attractions.</p>
            </div>
            <div class="location-card">
                <div class="location-icon">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
                <h3>Nationwide Coverage</h3>
                <p>With accommodations across the United States, we're ready to serve you wherever your journey takes you, from coast to coast.</p>
            </div>
            <div class="location-card">
                <div class="location-icon">
                    <i class="fas fa-home"></i>
                </div>
                <h3>Quality Neighborhoods</h3>
                <p>Every location is carefully selected for safety, convenience, and quality of life, ensuring you feel comfortable and secure.</p>
            </div>
        </div>
        <div class="row mt-5">
            <div class="col-12">
                <div class="story-content text-center">
                    <p style="margin: 0;"><strong>With 3S, clients aren't just renting property; they're investing in a life filled with awe-inspiring locations and luxurious living.</strong> Our unwavering commitment to extraordinary locations and superior quality makes us a top choice for those seeking the pinnacle of real estate excellence.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="team-section">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="section-title">Our Seasoned Team</h2>
            </div>
        </div>
        <div class="team-intro">
            <p>Our experienced professionals bring decades of combined expertise in real estate, hospitality, and customer service. We're passionate about what we do and dedicated to making your housing experience exceptional. From property selection to ongoing support, our team is here to ensure every detail is handled with care and professionalism.</p>
        </div>
        <div class="team-stats">
            <div class="stat-box">
                <span class="stat-number">500+</span>
                <span class="stat-label">Happy Clients</span>
            </div>
            <div class="stat-box">
                <span class="stat-number">15+</span>
                <span class="stat-label">Years Experience</span>
            </div>
            <div class="stat-box">
                <span class="stat-number">200+</span>
                <span class="stat-label">Properties</span>
            </div>
            <div class="stat-box">
                <span class="stat-number">24/7</span>
                <span class="stat-label">Support Available</span>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>Ready to Experience the Difference?</h2>
            <p>Let us help you find the perfect accommodations for your needs. Discover our story, values, and commitment to excellence.</p>
            <a href="#contact" class="cta-btn">Get Started Today</a>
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
                <img src="images/corporate_housing_providers_association_RGB.png" alt="SDVOSB Logo">
                <img src="images/209-2092966_transparent-sdvosb-logo-png-service-disabled-veteran-owned.png" alt="CHPA Logo">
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