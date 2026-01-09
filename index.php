<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MAC Table Attack - Network Security</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #dc2626;
            --primary-dark: #991b1b;
            --secondary: #b91c1c;
            --secondary-dark: #7f1d1d;
            --danger: #ef4444;
            --success: #10b981;
            --warning: #f59e0b;
            --info: #3b82f6;
            --dark: #0a0a0a;
            --light: #f8f9fa;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            color: #fff;
            background: #000;
            scroll-behavior: smooth;
            overflow-x: hidden;
        }

        /* Animated Background */
        .animated-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: 
                radial-gradient(ellipse at 20% 20%, rgba(220, 38, 38, 0.15) 0%, transparent 50%),
                radial-gradient(ellipse at 80% 80%, rgba(185, 28, 28, 0.15) 0%, transparent 50%),
                radial-gradient(ellipse at 50% 50%, rgba(220, 38, 38, 0.05) 0%, transparent 70%),
                linear-gradient(180deg, #000 0%, #0a0a0a 100%);
        }

        .animated-bg::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                repeating-linear-gradient(0deg, rgba(220, 38, 38, 0.03) 0px, transparent 1px, transparent 2px, rgba(220, 38, 38, 0.03) 3px),
                repeating-linear-gradient(90deg, rgba(220, 38, 38, 0.03) 0px, transparent 1px, transparent 2px, rgba(220, 38, 38, 0.03) 3px);
            animation: gridMove 20s linear infinite;
        }

        @keyframes gridMove {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }

        /* Floating Particles */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            pointer-events: none;
        }

        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: var(--primary);
            border-radius: 50%;
            opacity: 0.3;
            animation: float 15s infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) translateX(0); opacity: 0; }
            10% { opacity: 0.3; }
            90% { opacity: 0.3; }
            100% { transform: translateY(-100vh) translateX(50px); opacity: 0; }
        }

        /* Navigation */
        .navbar {
            background: rgba(0, 0, 0, 0.95) !important;
            backdrop-filter: blur(20px);
            box-shadow: 0 4px 30px rgba(220, 38, 38, 0.2);
            padding: 1rem 2rem;
            border-bottom: 1px solid rgba(220, 38, 38, 0.1);
        }

        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary), var(--danger));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 0 30px rgba(220, 38, 38, 0.3);
        }

        .nav-link {
            color: #fff !important;
            font-weight: 600;
            margin: 0 1rem;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--danger));
            transition: width 0.3s ease;
            box-shadow: 0 0 10px var(--primary);
        }

        .nav-link:hover::after {
            width: 100%;
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            padding: 100px 20px 50px;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 800px;
            height: 800px;
            background: radial-gradient(circle, rgba(220, 38, 38, 0.2) 0%, transparent 70%);
            animation: pulse 4s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: translate(-50%, -50%) scale(1); opacity: 0.5; }
            50% { transform: translate(-50%, -50%) scale(1.1); opacity: 0.8; }
        }

        /* SVG Background Pattern */
        .hero-svg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0.05;
            z-index: 0;
        }

        .hero-content {
            text-align: center;
            color: #fff;
            z-index: 2;
            animation: fadeInUp 1s ease;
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

        .hero-icon {
            font-size: 6rem;
            margin-bottom: 2rem;
            background: linear-gradient(135deg, var(--primary), var(--danger));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: pulseIcon 2s infinite;
            filter: drop-shadow(0 0 30px rgba(220, 38, 38, 0.5));
        }

        @keyframes pulseIcon {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .hero h1 {
            font-size: 5rem;
            font-weight: 900;
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, #dc2626 0%, #ef4444 50%, #fca5a5 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1.2;
            text-shadow: 0 0 80px rgba(220, 38, 38, 0.5);
            letter-spacing: -2px;
        }

        .hero p {
            font-size: 1.5rem;
            margin-bottom: 2rem;
            color: rgba(255, 255, 255, 0.8);
            font-weight: 300;
        }

        .btn-hero {
            padding: 18px 50px;
            margin: 10px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), var(--danger));
            color: #fff;
            box-shadow: 0 10px 40px rgba(220, 38, 38, 0.4);
            position: relative;
            overflow: hidden;
        }

        .btn-primary-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }

        .btn-primary-custom:hover::before {
            left: 100%;
        }

        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 50px rgba(220, 38, 38, 0.6);
        }

        .btn-outline-custom {
            background: transparent;
            color: #fff;
            border: 2px solid var(--primary);
            box-shadow: 0 0 20px rgba(220, 38, 38, 0.3);
        }

        .btn-outline-custom:hover {
            background: var(--primary);
            transform: translateY(-3px);
            box-shadow: 0 10px 40px rgba(220, 38, 38, 0.5);
        }

        /* Stats Section */
        .stats-section {
            padding: 80px 20px;
            position: relative;
            background: linear-gradient(180deg, transparent 0%, rgba(220, 38, 38, 0.05) 100%);
        }

        .stat-card {
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(220, 38, 38, 0.2);
            border-radius: 20px;
            padding: 50px 40px;
            text-align: center;
            transition: all 0.3s ease;
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(220, 38, 38, 0.1) 0%, transparent 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .stat-card:hover::before {
            opacity: 1;
        }

        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 60px rgba(220, 38, 38, 0.3);
            border-color: rgba(220, 38, 38, 0.6);
        }

        .stat-icon {
            font-size: 4rem;
            margin-bottom: 25px;
            position: relative;
            z-index: 1;
        }

        .stat-card.danger { border-left: 5px solid var(--danger); }
        .stat-card.danger .stat-icon { color: var(--danger); text-shadow: 0 0 20px var(--danger); }

        .stat-card.warning { border-left: 5px solid var(--warning); }
        .stat-card.warning .stat-icon { color: var(--warning); text-shadow: 0 0 20px var(--warning); }

        .stat-card.info { border-left: 5px solid var(--primary); }
        .stat-card.info .stat-icon { color: var(--primary); text-shadow: 0 0 20px var(--primary); }

        .stat-number {
            font-size: 4rem;
            font-weight: 900;
            color: #fff;
            margin-bottom: 10px;
            position: relative;
            z-index: 1;
        }

        .stat-label {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.7);
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 600;
            position: relative;
            z-index: 1;
        }

        /* Content Section */
        .content-section {
            padding: 100px 20px;
            position: relative;
        }

        .section-title {
            font-size: 3.5rem;
            font-weight: 900;
            text-align: center;
            margin-bottom: 20px;
            color: #fff;
            background: linear-gradient(135deg, #fff 0%, #dc2626 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -1px;
        }

        .section-subtitle {
            text-align: center;
            font-size: 1.3rem;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 60px;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
            font-weight: 300;
        }

        .content-card {
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(220, 38, 38, 0.2);
            border-radius: 20px;
            padding: 50px;
            margin-bottom: 30px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .content-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(220, 38, 38, 0.1) 0%, transparent 70%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .content-card:hover::before {
            opacity: 1;
        }

        .content-card:hover {
            transform: translateY(-5px);
            border-color: rgba(220, 38, 38, 0.5);
            box-shadow: 0 20px 60px rgba(220, 38, 38, 0.2);
        }

        .content-card h3 {
            font-size: 2.2rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            position: relative;
            z-index: 1;
        }

        .content-card p {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.8;
            position: relative;
            z-index: 1;
        }

        .content-card ul {
            list-style: none;
            padding: 0;
            position: relative;
            z-index: 1;
        }

        .content-card li {
            padding: 15px 0;
            color: rgba(255, 255, 255, 0.8);
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.3s ease;
        }

        .content-card li:hover {
            padding-left: 10px;
            color: #fff;
        }

        .content-card li:last-child {
            border-bottom: none;
        }

        .content-card li i {
            color: var(--success);
            font-size: 1.2rem;
        }

        /* Attack Steps */
        .step-card {
            background: linear-gradient(135deg, rgba(220, 38, 38, 0.1), rgba(0, 0, 0, 0.6));
            border-left: 5px solid var(--primary);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 25px;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(220, 38, 38, 0.2);
        }

        .step-card:hover {
            transform: translateX(10px);
            box-shadow: 0 10px 40px rgba(220, 38, 38, 0.3);
            border-color: rgba(220, 38, 38, 0.5);
        }

        .step-number {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--primary), var(--danger));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            font-weight: 900;
            color: #fff;
            flex-shrink: 0;
            box-shadow: 0 5px 20px rgba(220, 38, 38, 0.4);
        }

        .step-content {
            flex: 1;
        }

        .step-content h4 {
            color: #fff;
            font-size: 1.4rem;
            margin-bottom: 8px;
            font-weight: 700;
        }

        .step-content p {
            color: rgba(255, 255, 255, 0.7);
            margin: 0;
            font-size: 1.05rem;
        }

        /* Code Block */
        .code-block {
            background: #0a0a0a;
            border: 1px solid rgba(220, 38, 38, 0.3);
            border-radius: 15px;
            padding: 35px;
            margin: 30px 0;
            overflow-x: auto;
            box-shadow: inset 0 2px 10px rgba(0, 0, 0, 0.5);
            position: relative;
        }

        .code-block::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--primary), transparent);
        }

        .code-block pre {
            color: #10b981;
            margin: 0;
            font-family: 'Courier New', monospace;
            font-size: 1rem;
            line-height: 1.8;
        }

        .code-comment {
            color: #6b7280;
        }

        /* Interactive Demo */
        .demo-section {
            background: rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(220, 38, 38, 0.2);
            border-radius: 20px;
            padding: 60px;
            margin: 40px 0;
            backdrop-filter: blur(20px);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .mac-table {
            background: #0a0a0a;
            border-radius: 15px;
            padding: 40px;
            margin: 30px 0;
            border: 1px solid rgba(220, 38, 38, 0.3);
            box-shadow: inset 0 2px 20px rgba(0, 0, 0, 0.5);
        }

        .progress-bar-custom {
            height: 50px;
            border-radius: 25px;
            background: #1a1a1a;
            overflow: hidden;
            position: relative;
            margin: 20px 0;
            border: 1px solid rgba(220, 38, 38, 0.2);
            box-shadow: inset 0 2px 10px rgba(0, 0, 0, 0.5);
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--success), var(--warning), var(--danger));
            transition: width 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: 1.1rem;
            box-shadow: 0 0 20px rgba(220, 38, 38, 0.5);
        }

        .demo-btn {
            background: linear-gradient(135deg, var(--primary), var(--danger));
            color: #fff;
            border: none;
            padding: 20px 60px;
            border-radius: 50px;
            font-size: 1.3rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 25px;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 10px 40px rgba(220, 38, 38, 0.4);
            position: relative;
            overflow: hidden;
        }

        .demo-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s;
        }

        .demo-btn:hover:not(:disabled)::before {
            left: 100%;
        }

        .demo-btn:hover:not(:disabled) {
            transform: scale(1.02);
            box-shadow: 0 15px 50px rgba(220, 38, 38, 0.6);
        }

        .demo-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .mac-entry {
            color: var(--success);
            font-family: 'Courier New', monospace;
            padding: 8px 0;
            animation: slideIn 0.3s ease;
            font-size: 0.95rem;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Prevention Section */
        .prevention-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .prevention-card {
            background: rgba(0, 0, 0, 0.6);
            border: 2px solid rgba(16, 185, 129, 0.3);
            border-radius: 20px;
            padding: 40px;
            transition: all 0.3s ease;
            backdrop-filter: blur(20px);
            position: relative;
            overflow: hidden;
        }

        .prevention-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.1) 0%, transparent 70%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .prevention-card:hover::before {
            opacity: 1;
        }

        .prevention-card:hover {
            transform: translateY(-10px);
            border-color: var(--success);
            box-shadow: 0 20px 60px rgba(16, 185, 129, 0.2);
        }

        .prevention-card i {
            font-size: 3rem;
            color: var(--success);
            margin-bottom: 20px;
            text-shadow: 0 0 20px rgba(16, 185, 129, 0.5);
            position: relative;
            z-index: 1;
        }

        .prevention-card h4 {
            color: #fff;
            font-size: 1.6rem;
            margin-bottom: 15px;
            font-weight: 700;
            position: relative;
            z-index: 1;
        }

        .prevention-card p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 1.05rem;
            line-height: 1.7;
            position: relative;
            z-index: 1;
        }

        /* Footer */
        footer {
            background: rgba(0, 0, 0, 0.9);
            color: rgba(255, 255, 255, 0.7);
            padding: 50px 20px;
            text-align: center;
            margin-top: 100px;
            border-top: 1px solid rgba(220, 38, 38, 0.2);
        }

        footer p {
            margin: 0;
            font-size: 1.1rem;
        }

        /* Badge Styles */
        .badge {
            padding: 12px 25px;
            border-radius: 25px;
            font-weight: 700;
            font-size: 1.1rem;
            letter-spacing: 1px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.8rem;
            }

            .hero p {
                font-size: 1.2rem;
            }

            .section-title {
                font-size: 2.5rem;
            }

            .stat-number {
                font-size: 3rem;
            }

            .btn-hero {
                padding: 15px 35px;
                font-size: 1rem;
            }

            .content-card {
                padding: 30px;
            }

            .demo-section {
                padding: 30px;
            }

            .mac-table {
                padding: 25px;
            }
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 12px;
        }

        ::-webkit-scrollbar-track {
            background: #0a0a0a;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, var(--primary), var(--danger));
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary);
        }
    </style>
</head>
<body>

    <!-- Animated Background -->
    <div class="animated-bg"></div>

    <!-- Floating Particles -->
    <div class="particles" id="particles"></div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#home">
                <i class="fas fa-shield-alt"></i> MAC Attack Security
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#attack">Attack</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#prevention">Prevention</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#demo">Demo</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <!-- SVG Background -->
        <svg class="hero-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
            <path fill="url(#gradient)" fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,112C672,96,768,96,864,112C960,128,1056,160,1152,160C1248,160,1344,128,1392,112L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
            <defs>
                <linearGradient id="gradient" x1="0%" y1="0%"x2="100%" y2="100%">
                    <stop offset="0%" style="stop-color:#dc2626;stop-opacity:0.3" />
                    <stop offset="50%" style="stop-color:#ef4444;stop-opacity:0.2" />
                    <stop offset="100%" style="stop-color:#b91c1c;stop-opacity:0.1" />
                </linearGradient>
            </defs>
        </svg>

        <div class="container">
            <div class="hero-content">
                <div class="hero-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h1>MAC Table Attack</h1>
                <p>Understanding MAC Flooding & Network Security Vulnerabilities</p>
                <div>
                    <a href="#attack" class="btn-hero btn-primary-custom">Learn About Attack</a>
                    <a href="#prevention" class="btn-hero btn-outline-custom">Prevention Guide</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section" id="stats">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="stat-card danger">
                        <div class="stat-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="stat-number">155K+</div>
                        <div class="stat-label">Fake MACs per Minute</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card warning">
                        <div class="stat-icon">
                            <i class="fas fa-network-wired"></i>
                        </div>
                        <div class="stat-number">Layer 2</div>
                        <div class="stat-label">OSI Layer Targeted</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card info">
                        <div class="stat-icon">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <div class="stat-number">&lt; 60s</div>
                        <div class="stat-label">Time to Fill MAC Table</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- What is MAC Table -->
    <section class="content-section">
        <div class="container">
            <h2 class="section-title">What is a MAC Address Table?</h2>
            <p class="section-subtitle">
                A MAC address table (CAM table) is a database that network switches use to store mappings 
                between MAC addresses and physical switch ports.
            </p>

            <div class="row">
                <div class="col-md-6">
                    <div class="content-card" style="border-left: 5px solid var(--success);">
                        <h3>
                            <i class="fas fa-check-circle"></i>
                            Normal Operation
                        </h3>
                        <ul>
                            <li><i class="fas fa-check"></i> Learns MAC addresses dynamically</li>
                            <li><i class="fas fa-check"></i> Forwards traffic to specific ports</li>
                            <li><i class="fas fa-check"></i> Stores 8K-128K entries typically</li>
                            <li><i class="fas fa-check"></i> Efficient network operation</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="content-card" style="border-left: 5px solid var(--danger);">
                        <h3>
                            <i class="fas fa-times-circle"></i>
                            Under Attack
                        </h3>
                        <ul>
                            <li><i class="fas fa-times" style="color: var(--danger);"></i> Table overflow with fake MACs</li>
                            <li><i class="fas fa-times" style="color: var(--danger);"></i> Switch enters fail-open mode</li>
                            <li><i class="fas fa-times" style="color: var(--danger);"></i> Broadcasts ALL traffic</li>
                            <li><i class="fas fa-times" style="color: var(--danger);"></i> Network security compromised</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Attack Section -->
    <section class="content-section" id="attack" style="background: rgba(220, 38, 38, 0.05);">
        <div class="container">
            <h2 class="section-title">How MAC Flooding Attack Works</h2>
            <p class="section-subtitle">
                A MAC flooding attack overwhelms a switch's MAC address table with thousands of fake MAC addresses, 
                forcing it to broadcast all traffic to all ports.
            </p>

            <div class="content-card">
                <h3>
                    <i class="fas fa-exclamation-triangle"></i>
                    Attack Process
                </h3>

                <div class="step-card">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h4>Attacker Connects to Network</h4>
                        <p>The attacker gains access to the network</p>
                    </div>
                </div>

                <div class="step-card">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h4>Sends Fake MAC Addresses</h4>
                        <p>Thousands of packets with random fake MAC addresses are sent</p>
                    </div>
                </div>

                <div class="step-card">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h4>MAC Table Fills Up</h4>
                        <p>Switch's MAC address table reaches maximum capacity</p>
                    </div>
                </div>

                <div class="step-card">
                    <div class="step-number">4</div>
                    <div class="step-content">
                        <h4>Switch Can't Learn New MACs</h4>
                        <p>No room for legitimate MAC addresses</p>
                    </div>
                </div>

                <div class="step-card">
                    <div class="step-number">5</div>
                    <div class="step-content">
                        <h4>Enters Fail-Open Mode</h4>
                        <p>Switch starts broadcasting all traffic to all ports</p>
                    </div>
                </div>

                <div class="step-card">
                    <div class="step-number">6</div>
                    <div class="step-content">
                        <h4>Data Interception</h4>
                        <p>Attacker uses packet sniffer to capture sensitive data</p>
                    </div>
                </div>
            </div>

            <!-- Attack Tools -->
            <div class="content-card" style="margin-top: 40px;">
                <h3>
                    <i class="fas fa-terminal"></i>
                    Attack Tools & Commands
                </h3>
                <p>Common tool used for MAC flooding attacks:</p>

                <div class="code-block">
                    <pre><span class="code-comment"># Install macof (from dsniff package)</span>
sudo apt-get install dsniff

<span class="code-comment"># Launch MAC flooding attack</span>
sudo macof -i eth0

<span class="code-comment"># Attack with specific parameters</span>
sudo macof -i eth0 -n 1000 -d 192.168.1.1</pre>
                </div>
            </div>
        </div>
    </section>

    <!-- Interactive Demo -->
    <section class="content-section" id="demo">
        <div class="container">
            <h2 class="section-title">Interactive Demo</h2>
            <p class="section-subtitle">
                See how a MAC flooding attack fills up a switch's MAC address table
            </p>

            <div class="demo-section">
                <div class="mac-table">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 style="color: #fff; margin: 0;">Switch MAC Table Status</h3>
                        <span id="statusBadge" class="badge bg-success" style="font-size: 1rem; padding: 10px 20px;">
                            ✓ Normal
                        </span>
                    </div>

                    <div class="mb-4">
                        <div class="d-flex justify-content-between text-white mb-2">
                            <span>MAC Entries: <span id="macCount">5</span> / 200</span>
                            <span id="percentage">2.5%</span>
                        </div>
                        <div class="progress-bar-custom">
                            <div class="progress-fill" id="progressFill" style="width: 2.5%;">
                                2.5%
                            </div>
                        </div>
                    </div>

                    <div id="macEntries" style="font-family: 'Courier New', monospace; max-height: 300px; overflow-y: auto;">
                        <div style="color: var(--success);">[INFO] Switch initialized - 5 legitimate entries</div>
                    </div>

                    <button class="demo-btn" id="attackBtn" onclick="runAttack()">
                        <i class="fas fa-bolt"></i> Launch MAC Flooding Attack
                    </button>
                </div>
            </div>
        </div>
    </section>
<!-- Real-Life Attack Scenario Section -->
<!-- ADD THIS SECTION AFTER THE ATTACK SECTION (after id="attack") AND BEFORE THE DEMO SECTION (before id="demo") -->

<section class="content-section" style="background: linear-gradient(180deg, rgba(220, 38, 38, 0.05) 0%, rgba(0, 0, 0, 0.3) 50%, rgba(220, 38, 38, 0.05) 100%);">
    <div class="container">
        <h2 class="section-title">Real-Life Attack Case Study</h2>
        <p class="section-subtitle">
            How a Fortune 500 technology company faced and overcame a sophisticated MAC flooding attack
        </p>

        <!-- Main Case Study Card -->
        <div class="content-card" style="border: 2px solid rgba(220, 38, 38, 0.4); position: relative; overflow: hidden;">
            <div style="position: absolute; top: 0; left: 0; width: 100%; height: 5px; background: linear-gradient(90deg, #dc2626, #ef4444, #dc2626); animation: shimmer 3s infinite;"></div>
            
            <!-- Company Header -->
            <div style="display: flex; align-items: center; gap: 25px; margin-bottom: 40px; flex-wrap: wrap;">
                <div style="width: 100px; height: 100px; background: linear-gradient(135deg, #0078d4, #005a9e); border-radius: 20px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; box-shadow: 0 10px 40px rgba(0, 120, 212, 0.4);">
                    <!-- Microsoft-style Logo -->
                    <svg width="60" height="60" viewBox="0 0 24 24">
                        <rect x="1" y="1" width="10" height="10" fill="#f25022"/>
                        <rect x="13" y="1" width="10" height="10" fill="#7fba00"/>
                        <rect x="1" y="13" width="10" height="10" fill="#00a4ef"/>
                        <rect x="13" y="13" width="10" height="10" fill="#ffb900"/>
                    </svg>
                </div>
                <div style="flex: 1;">
                    <h3 style="color: #fff; font-size: 2.5rem; margin: 0; font-weight: 900;">TechCorp Global</h3>
                    <p style="color: rgba(255, 255, 255, 0.6); margin: 8px 0 0 0; font-size: 1.1rem;">Fortune 500 Technology Corporation</p>
                    <div style="display: flex; gap: 15px; margin-top: 15px; flex-wrap: wrap;">
                        <span style="background: rgba(220, 38, 38, 0.2); color: #ef4444; padding: 8px 20px; border-radius: 20px; font-size: 0.9rem; font-weight: 600; border: 1px solid rgba(220, 38, 38, 0.4);">
                            <i class="fas fa-calendar"></i> March 2023
                        </span>
                        <span style="background: rgba(239, 68, 68, 0.2); color: #fca5a5; padding: 8px 20px; border-radius: 20px; font-size: 0.9rem; font-weight: 600; border: 1px solid rgba(239, 68, 68, 0.4);">
                            <i class="fas fa-map-marker-alt"></i> Seattle Campus
                        </span>
                        <span style="background: rgba(245, 158, 11, 0.2); color: #fbbf24; padding: 8px 20px; border-radius: 20px; font-size: 0.9rem; font-weight: 600; border: 1px solid rgba(245, 158, 11, 0.4);">
                            <i class="fas fa-exclamation-triangle"></i> Severity: CRITICAL
                        </span>
                    </div>
                </div>
            </div>

            <!-- Incident Overview -->
            <div style="background: rgba(220, 38, 38, 0.1); border-left: 5px solid #dc2626; padding: 30px; border-radius: 15px; margin-bottom: 40px;">
                <h4 style="color: #dc2626; font-size: 1.8rem; margin-bottom: 15px; font-weight: 700;">
                    <i class="fas fa-exclamation-circle"></i> The Incident
                </h4>
                <p style="color: rgba(255, 255, 255, 0.9); font-size: 1.15rem; line-height: 1.8; margin: 0;">
                    On March 15, 2023, at 2:47 AM PST, TechCorp Global's Building 44 network infrastructure experienced a sophisticated MAC flooding attack that compromised network security across 12 floors, affecting over 2,500 employees. The attack exploited unsecured switch ports in a newly renovated conference center, leading to a network-wide security breach that exposed sensitive internal communications and project data.
                </p>
            </div>

            <!-- Attack Timeline with SVG -->
            <div style="margin: 50px 0;">
                <h4 style="color: #fff; font-size: 2rem; margin-bottom: 35px; text-align: center; font-weight: 700;">
                    <i class="fas fa-clock"></i> Attack Timeline
                </h4>
                <div style="padding: 40px; background: rgba(0, 0, 0, 0.5); border-radius: 20px; border: 1px solid rgba(220, 38, 38, 0.3);">
                    <svg width="100%" height="600" viewBox="0 0 1100 600" style="max-width: 100%;">
                        <!-- Vertical Timeline -->
                        <line x1="100" y1="50" x2="100" y2="550" stroke="#dc2626" stroke-width="4" stroke-dasharray="10,5">
                            <animate attributeName="stroke-dashoffset" from="0" to="30" dur="3s" repeatCount="indefinite"/>
                        </line>
                        
                        <!-- Event 1: Initial Breach -->
                        <g>
                            <circle cx="100" cy="80" r="35" fill="#dc2626" opacity="0.3">
                                <animate attributeName="r" values="35;45;35" dur="2s" repeatCount="indefinite"/>
                            </circle>
                            <circle cx="100" cy="80" r="25" fill="#dc2626"/>
                            <text x="100" y="88" text-anchor="middle" fill="#fff" font-size="18" font-weight="bold">1</text>
                            
                            <rect x="180" y="50" width="400" height="80" fill="rgba(0,0,0,0.6)" stroke="#dc2626" stroke-width="2" rx="10"/>
                            <text x="200" y="75" fill="#dc2626" font-size="16" font-weight="bold">02:47 AM - Attacker Gains Access</text>
                            <text x="200" y="100" fill="#fff" font-size="13">Individual poses as overnight IT contractor</text>
                            <text x="200" y="118" fill="rgba(255,255,255,0.7)" font-size="12">• Plugs device into conference room port 24/0/8</text>
                            
                            <!-- Icon -->
                            <foreignObject x="620" y="55" width="70" height="70">
                                <div style="width: 70px; height: 70px; background: rgba(220, 38, 38, 0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid #dc2626;">
                                    <i class="fas fa-user-secret" style="font-size: 2rem; color: #dc2626;"></i>
                                </div>
                            </foreignObject>
                        </g>

                        <!-- Event 2: Attack Launch -->
                        <g>
                            <circle cx="100" cy="190" r="35" fill="#ef4444" opacity="0.3">
                                <animate attributeName="r" values="35;45;35" dur="2s" repeatCount="indefinite" begin="0.5s"/>
                            </circle>
                            <circle cx="100" cy="190" r="25" fill="#ef4444"/>
                            <text x="100" y="198" text-anchor="middle" fill="#fff" font-size="18" font-weight="bold">2</text>
                            
                            <rect x="180" y="160" width="400" height="80" fill="rgba(0,0,0,0.6)" stroke="#ef4444" stroke-width="2" rx="10"/>
                            <text x="200" y="185" fill="#ef4444" font-size="16" font-weight="bold">02:49 AM - MAC Flooding Begins</text>
                            <text x="200" y="210" fill="#fff" font-size="13">Custom script floods network switches</text>
                            <text x="200" y="228" fill="rgba(255,255,255,0.7)" font-size="12">• 170,000 fake MAC addresses per minute</text>
                            
                            <foreignObject x="620" y="165" width="70" height="70">
                                <div style="width: 70px; height: 70px; background: rgba(239, 68, 68, 0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid #ef4444;">
                                    <i class="fas fa-laptop-code" style="font-size: 2rem; color: #ef4444;"></i>
                                </div>
                            </foreignObject>
                        </g>

                        <!-- Event 3: Switch Overflow -->
                        <g>
                            <circle cx="100" cy="300" r="35" fill="#f59e0b" opacity="0.3">
                                <animate attributeName="r" values="35;45;35" dur="2s" repeatCount="indefinite" begin="1s"/>
                            </circle>
                            <circle cx="100" cy="300" r="25" fill="#f59e0b"/>
                            <text x="100" y="308" text-anchor="middle" fill="#fff" font-size="18" font-weight="bold">3</text>
                            
                            <rect x="180" y="270" width="400" height="80" fill="rgba(0,0,0,0.6)" stroke="#f59e0b" stroke-width="2" rx="10"/>
                            <text x="200" y="295" fill="#f59e0b" font-size="16" font-weight="bold">02:52 AM - CAM Tables Full</text>
                            <text x="200" y="320" fill="#fff" font-size="13">All 8 access switches reach capacity</text>
                            <text x="200" y="338" fill="rgba(255,255,255,0.7)" font-size="12">• 128,000 entries filled on Cisco Catalyst 9300</text>
                            
                            <foreignObject x="620" y="275" width="70" height="70">
                                <div style="width: 70px; height: 70px; background: rgba(245, 158, 11, 0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid #f59e0b;">
                                    <i class="fas fa-database" style="font-size: 2rem; color: #f59e0b;"></i>
                                </div>
                            </foreignObject>
                        </g>

                        <!-- Event 4: Broadcast Mode -->
                        <g>
                            <circle cx="100" cy="410" r="35" fill="#dc2626" opacity="0.3">
                                <animate attributeName="r" values="35;45;35" dur="2s" repeatCount="indefinite" begin="1.5s"/>
                            </circle>
                            <circle cx="100" cy="410" r="25" fill="#dc2626"/>
                            <text x="100" y="418" text-anchor="middle" fill="#fff" font-size="18" font-weight="bold">4</text>
                            
                            <rect x="180" y="380" width="400" height="80" fill="rgba(0,0,0,0.6)" stroke="#dc2626" stroke-width="2" rx="10"/>
                            <text x="200" y="405" fill="#dc2626" font-size="16" font-weight="bold">02:53 AM - Fail-Open Triggered</text>
                            <text x="200" y="430" fill="#fff" font-size="13">Switches broadcast all traffic to all ports</text>
                            <text x="200" y="448" fill="rgba(255,255,255,0.7)" font-size="12">• Packet sniffing captures sensitive data</text>
                            
                            <foreignObject x="620" y="385" width="70" height="70">
                                <div style="width: 70px; height: 70px; background: rgba(220, 38, 38, 0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid #dc2626;">
                                    <i class="fas fa-broadcast-tower" style="font-size: 2rem; color: #dc2626;"></i>
                                </div>
                            </foreignObject>
                        </g>

                        <!-- Event 5: Detection -->
                        <g>
                            <circle cx="100" cy="520" r="35" fill="#10b981" opacity="0.3">
                                <animate attributeName="r" values="35;45;35" dur="2s" repeatCount="indefinite" begin="2s"/>
                            </circle>
                            <circle cx="100" cy="520" r="25" fill="#10b981"/>
                            <text x="100" y="528" text-anchor="middle" fill="#fff" font-size="18" font-weight="bold">5</text>
                            
                            <rect x="180" y="490" width="400" height="80" fill="rgba(0,0,0,0.6)" stroke="#10b981" stroke-width="2" rx="10"/>
                            <text x="200" y="515" fill="#10b981" font-size="16" font-weight="bold">03:12 AM - Security Team Alerted</text>
                            <text x="200" y="540" fill="#fff" font-size="13">Anomaly detection system triggers alert</text>
                            <text x="200" y="558" fill="rgba(255,255,255,0.7)" font-size="12">• SOC team begins incident response</text>
                            
                            <foreignObject x="620" y="495" width="70" height="70">
                                <div style="width: 70px; height: 70px; background: rgba(16, 185, 129, 0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 2px solid #10b981;">
                                    <i class="fas fa-shield-alt" style="font-size: 2rem; color: #10b981;"></i>
                                </div>
                            </foreignObject>
                        </g>

                        <!-- Alert indicators -->
                        <g>
                            <polygon points="900,100 920,80 940,100 920,120" fill="#dc2626" opacity="0.6">
                                <animateTransform attributeName="transform" type="translate" values="0,0; 0,-20; 0,0" dur="1s" repeatCount="indefinite"/>
                            </polygon>
                            <polygon points="900,200 920,180 940,200 920,220" fill="#ef4444" opacity="0.6">
                                <animateTransform attributeName="transform" type="translate" values="0,0; 0,-20; 0,0" dur="1s" repeatCount="indefinite" begin="0.3s"/>
                            </polygon>
                            <polygon points="900,300 920,280 940,300 920,320" fill="#f59e0b" opacity="0.6">
                                <animateTransform attributeName="transform" type="translate" values="0,0; 0,-20; 0,0" dur="1s" repeatCount="indefinite" begin="0.6s"/>
                            </polygon>
                        </g>
                    </svg>
                </div>
            </div>

            <!-- Impact Statistics -->
            <div style="background: linear-gradient(135deg, rgba(220, 38, 38, 0.2), rgba(239, 68, 68, 0.1)); border: 2px solid rgba(220, 38, 38, 0.5); border-radius: 20px; padding: 45px; margin: 50px 0;">
                <h4 style="color: #fff; font-size: 2rem; margin-bottom: 35px; text-align: center; font-weight: 700;">
                    <i class="fas fa-chart-line"></i> Attack Impact Assessment
                </h4>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 25px; margin-bottom: 30px;">
                    <div style="text-align: center; background: rgba(0,0,0,0.4); padding: 30px; border-radius: 15px; border: 1px solid rgba(220, 38, 38, 0.3);">
                        <i class="fas fa-clock" style="font-size: 2.5rem; color: #dc2626; margin-bottom: 15px;"></i>
                        <div style="font-size: 3.5rem; color: #dc2626; font-weight: 900; margin-bottom: 10px;">25min</div>
                        <div style="color: rgba(255,255,255,0.8); font-size: 1rem; text-transform: uppercase; letter-spacing: 1px;">Attack Duration</div>
                    </div>
                    <div style="text-align: center; background: rgba(0,0,0,0.4); padding: 30px; border-radius: 15px; border: 1px solid rgba(239, 68, 68, 0.3);">
                        <i class="fas fa-network-wired" style="font-size: 2.5rem; color: #ef4444; margin-bottom: 15px;"></i>
                        <div style="font-size: 3.5rem; color: #ef4444; font-weight: 900; margin-bottom: 10px;">8</div>
                        <div style="color: rgba(255,255,255,0.8); font-size: 1rem; text-transform: uppercase; letter-spacing: 1px;">Switches Affected</div>
                    </div>
                    <div style="text-align: center; background: rgba(0,0,0,0.4); padding: 30px; border-radius: 15px; border: 1px solid rgba(245, 158, 11, 0.3);">
                        <i class="fas fa-users" style="font-size: 2.5rem; color: #f59e0b; margin-bottom: 15px;"></i>
                        <div style="font-size: 3.5rem; color: #f59e0b; font-weight: 900; margin-bottom: 10px;">2,500+</div>
                        <div style="color: rgba(255,255,255,0.8); font-size: 1rem; text-transform: uppercase; letter-spacing: 1px;">Users Impacted</div>
                    </div>
                    <div style="text-align: center; background: rgba(0,0,0,0.4); padding: 30px; border-radius: 15px; border: 1px solid rgba(220, 38, 38, 0.3);">
                        <i class="fas fa-dollar-sign" style="font-size: 2.5rem; color: #dc2626; margin-bottom: 15px;"></i>
                        <div style="font-size: 3.5rem; color: #dc2626; font-weight: 900; margin-bottom: 10px;">$3.8M</div>
                        <div style="color: rgba(255,255,255,0.8); font-size: 1rem; text-transform: uppercase; letter-spacing: 1px;">Estimated Damages</div>
                    </div>
                </div>

                <!-- Detailed Breakdown -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-top: 30px;">
                    <div style="background: rgba(0,0,0,0.5); padding: 25px; border-radius: 12px; border-left: 4px solid #dc2626;">
                        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 12px;">
                            <i class="fas fa-shield-alt" style="color: #dc2626; font-size: 1.8rem;"></i>
                            <h5 style="color: #fff; margin: 0; font-size: 1.2rem; font-weight: 700;">Data Exposed</h5>
                        </div>
                        <ul style="list-style: none; padding: 0; margin: 0; color: rgba(255,255,255,0.7); font-size: 0.95rem;">
                            <li style="padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.05);">• 847 email credentials captured</li>
                            <li style="padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.05);">• 234 internal documents intercepted</li>
                            <li style="padding: 8px 0;">• Source code fragments exposed</li>
                        </ul>
                    </div>
                    <div style="background: rgba(0,0,0,0.5); padding: 25px; border-radius: 12px; border-left: 4px solid #ef4444;">
                        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 12px;">
                            <i class="fas fa-server" style="color: #ef4444; font-size: 1.8rem;"></i>
                            <h5 style="color: #fff; margin: 0; font-size: 1.2rem; font-weight: 700;">Infrastructure</h5>
                        </div>
                        <ul style="list-style: none; padding: 0; margin: 0; color: rgba(255,255,255,0.7); font-size: 0.95rem;">
                            <li style="padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.05);">• 1.02 million fake MAC entries</li>
                            <li style="padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.05);">• 12 floors network compromised</li>
                            <li style="padding: 8px 0;">• Building 44 entirely affected</li>
                        </ul>
                    </div>
                    <div style="background: rgba(0,0,0,0.5); padding: 25px; border-radius: 12px; border-left: 4px solid #f59e0b;">
                        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 12px;">
                            <i class="fas fa-business-time" style="color: #f59e0b; font-size: 1.8rem;"></i>
                            <h5 style="color: #fff; margin: 0; font-size: 1.2rem; font-weight: 700;">Business Impact</h5>
                        </div>
                        <ul style="list-style: none; padding: 0; margin: 0; color: rgba(255,255,255,0.7); font-size: 0.95rem;">
                            <li style="padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.05);">• 4.5 hours network downtime</li>
                            <li style="padding: 8px 0; border-bottom: 1px solid rgba(255,255,255,0.05);">• 3 major projects delayed</li>
                            <li style="padding: 8px 0;">• Customer notifications required</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- The Solution Section -->
            <div style="margin-top: 60px;">
                <h4 style="color: #10b981; font-size: 2.5rem; margin-bottom: 40px; text-align: center; font-weight: 900;">
                    <i class="fas fa-tools"></i> How TechCorp Overcame the Attack
                </h4>

                <!-- Immediate Response -->
                <div style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(16, 185, 129, 0.05)); border: 2px solid rgba(16, 185, 129, 0.4); border-radius: 20px; padding: 40px; margin-bottom: 30px;">
                    <h5 style="color: #10b981; font-size: 1.8rem; margin-bottom: 25px; font-weight: 700;">
                        <i class="fas fa-bolt"></i> Immediate Response (03:12 - 03:45 AM)
                    </h5>
                    
                    <div style="display: grid; gap: 20px;">
                        <!-- Step 1 -->
                        <div style="background: rgba(0,0,0,0.4); border-left: 5px solid #10b981; padding: 25px; border-radius: 12px; display: flex; align-items: start; gap: 20px;">
                            <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #10b981, #059669); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 1.5rem; color: #fff; font-weight: 900;">1</div>
                            <div style="flex: 1;">
                                <h6 style="color: #fff; font-size: 1.3rem; margin: 0 0 10px 0; font-weight: 700;">Isolated Affected Network Segment</h6>
                                <p style="color: rgba(255,255,255,0.7); margin: 0; line-height: 1.7;">Security Operations Center (SOC) immediately isolated Building 44's network segment using emergency VLAN quarantine protocols, preventing lateral movement to other campus buildings.</p>
                            </div>
                        </div>

                        <!-- Step 2 -->
                        <div style="background: rgba(0,0,0,0.4); border-left: 5px solid #10b981; padding: 25px; border-radius: 12px; display: flex; align-items: start; gap: 20px;">
                            <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #10b981, #059669); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 1.5rem; color: #fff; font-weight: 900;">2</div>
                            <div style="flex: 1;">
                                <h6 style="color: #fff; font-size: 1.3rem; margin: 0 0 10px 0; font-weight: 700;">Located Attacker's Physical Connection</h6>
                                <p style="color: rgba(255,255,255,0.7); margin: 0; line-height: 1.7;">Using switch MAC address logs and port monitoring data, network engineers identified the source as port 24/0/8 in conference room 44-3B. Security team apprehended the individual on-site.</p>
                            </div>
                        </div>

                        <!-- Step 3 -->
                        <div style="background: rgba(0,0,0,0.4); border-left: 5px solid #10b981; padding: 25px; border-radius: 12px; display: flex; align-items: start; gap: 20px;">
                            <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #10b981, #059669); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 1.5rem; color: #fff; font-weight: 900;">3</div>
                            <div style="flex: 1;">
                                <h6 style="color: #fff; font-size: 1.3rem; margin: 0 0 10px 0; font-weight: 700;">Cleared MAC Address Tables</h6>
                                <p style="color: rgba(255,255,255,0.7); margin: 0; line-height: 1.7;">Executed emergency clear commands on all affected Cisco Catalyst 9300 switches using: <code style="background: #000; padding: 4px 8px; border-radius: 4px; color: #10b981;">clear mac address-table dynamic</code> to flush fake entries.</p>
                            </div>
                        </div>

                        <!-- Step 4 -->
                        <div style="background: rgba(0,0,0,0.4); border-left: 5px solid #10b981; padding: 25px; border-radius: 12px; display: flex; align-items: start; gap: 20px;">
                            <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #10b981, #059669); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 1.5rem; color: #fff; font-weight: 900;">4</div>
                            <div style="flex: 1;">
                                <h6 style="color: #fff; font-size: 1.3rem; margin: 0 0 10px 0; font-weight: 700;">Restored Network Operations</h6>
                                <p style="color: rgba(255,255,255,0.7); margin: 0; line-height: 1.7;">After verification that the attacker was disconnected and MAC tables were cleared, network traffic was restored to normal operation at 03:45 AM.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Long-term Solutions -->
                <div style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(16, 185, 129, 0.05)); border: 2px solid rgba(16, 185, 129, 0.4); border-radius: 20px; padding: 40px; margin-bottom: 30px;">
                    <h5 style="color: #10b981; font-size: 1.8rem; margin-bottom: 25px; font-weight: 700;">
                        <i class="fas fa-shield-alt"></i> Long-Term Security Improvements
                    </h5>

                    <!-- Prevention Measures Grid -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px;">
                        <!-- Measure 1 -->
                        <div style="background: rgba(0,0,0,0.5); border: 2px solid rgba(16, 185, 129, 0.3); border-radius: 15px; padding: 30px; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-8px)'; this.style.borderColor='rgba(16, 185, 129, 0.6)'; this.style.boxShadow='0 15px 40px rgba(16, 185, 129, 0.3)';" onmouseout="this.style.transform='translateY(0)'; this.style.borderColor='rgba(16, 185, 129, 0.3)'; this.style.boxShadow='none';">
                            <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #10b981, #059669); border-radius: 15px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
                                <i class="fas fa-lock" style="font-size: 2rem; color: #fff;"></i>
                            </div>
                            <h6 style="color: #fff; font-size: 1.4rem; margin-bottom: 15px; font-weight: 700;">Port Security Implementation</h6>
                            <p style="color: rgba(255,255,255,0.7); margin-bottom: 15px; line-height: 1.7;">Deployed comprehensive port security across all 2,847 switch ports campus-wide:</p>
                            <div style="background: #000; padding: 20px; border-radius: 10px; border: 1px solid rgba(16, 185, 129, 0.3); margin-top: 15px;">
                                <code style="color: #10b981; font-size: 0.85rem; line-height: 1.8; display: block; white-space: pre;">switchport port-security
switchport port-security maximum 3
switchport port-security violation shutdown
switchport port-security aging time 2
switchport port-security mac-address sticky</code>
                            </div>
                        </div>

                        <!-- Measure 2 -->
                        <div style="background: rgba(0,0,0,0.5); border: 2px solid rgba(16, 185, 129, 0.3); border-radius: 15px; padding: 30px; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-8px)'; this.style.borderColor='rgba(16, 185, 129, 0.6)'; this.style.boxShadow='0 15px 40px rgba(16, 185, 129, 0.3)';" onmouseout="this.style.transform='translateY(0)'; this.style.borderColor='rgba(16, 185, 129, 0.3)'; this.style.boxShadow='none';">
                            <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #10b981, #059669); border-radius: 15px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
                                <i class="fas fa-user-check" style="font-size: 2rem; color: #fff;"></i>
                            </div>
                            <h6 style="color: #fff; font-size: 1.4rem; margin-bottom: 15px; font-weight: 700;">802.1X Authentication</h6>
                            <p style="color: rgba(255,255,255,0.7); margin-bottom: 15px; line-height: 1.7;">Implemented network access control requiring authentication before network access:</p>
                            <ul style="list-style: none; padding: 0; margin: 15px 0 0 0; color: rgba(255,255,255,0.7); font-size: 0.95rem;">
                                <li style="padding: 8px 0; display: flex; align-items: start; gap: 10px;"><i class="fas fa-check-circle" style="color: #10b981; margin-top: 3px;"></i><span>Certificate-based authentication</span></li>
                                <li style="padding: 8px 0; display: flex; align-items: start; gap: 10px;"><i class="fas fa-check-circle" style="color: #10b981; margin-top: 3px;"></i><span>RADIUS server integration</span></li>
                                <li style="padding: 8px 0; display: flex; align-items: start; gap: 10px;"><i class="fas fa-check-circle" style="color: #10b981; margin-top: 3px;"></i><span>Guest network isolation</span></li>
                            </ul>
                        </div>

                        <!-- Measure 3 -->
                        <div style="background: rgba(0,0,0,0.5); border: 2px solid rgba(16, 185, 129, 0.3); border-radius: 15px; padding: 30px; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-8px)'; this.style.borderColor='rgba(16, 185, 129, 0.6)'; this.style.boxShadow='0 15px 40px rgba(16, 185, 129, 0.3)';" onmouseout="this.style.transform='translateY(0)'; this.style.borderColor='rgba(16, 185, 129, 0.3)'; this.style.boxShadow='none';">
                            <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #10b981, #059669); border-radius: 15px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
                                <i class="fas fa-chart-line" style="font-size: 2rem; color: #fff;"></i>
                            </div>
                            <h6 style="color: #fff; font-size: 1.4rem; margin-bottom: 15px; font-weight: 700;">Enhanced Monitoring</h6>
                            <p style="color: rgba(255,255,255,0.7); margin-bottom: 15px; line-height: 1.7;">Deployed advanced network monitoring and alerting:</p>
                            <ul style="list-style: none; padding: 0; margin: 15px 0 0 0; color: rgba(255,255,255,0.7); font-size: 0.95rem;">
                                <li style="padding: 8px 0; display: flex; align-items: start; gap: 10px;"><i class="fas fa-check-circle" style="color: #10b981; margin-top: 3px;"></i><span>Real-time MAC table monitoring</span></li>
                                <li style="padding: 8px 0; display: flex; align-items: start; gap: 10px;"><i class="fas fa-check-circle" style="color: #10b981; margin-top: 3px;"></i><span>Splunk SIEM integration</span></li>
                                <li style="padding: 8px 0; display: flex; align-items: start; gap: 10px;"><i class="fas fa-check-circle" style="color: #10b981; margin-top: 3px;"></i><span>Automated threat response</span></li>
                            </ul>
                        </div>

                        <!-- Measure 4 -->
                        <div style="background: rgba(0,0,0,0.5); border: 2px solid rgba(16, 185, 129, 0.3); border-radius: 15px; padding: 30px; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-8px)'; this.style.borderColor='rgba(16, 185, 129, 0.6)'; this.style.boxShadow='0 15px 40px rgba(16, 185, 129, 0.3)';" onmouseout="this.style.transform='translateY(0)'; this.style.borderColor='rgba(16, 185, 129, 0.3)'; this.style.boxShadow='none';">
                            <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #10b981, #059669); border-radius: 15px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
                                <i class="fas fa-sitemap" style="font-size: 2rem; color: #fff;"></i>
                            </div>
                            <h6 style="color: #fff; font-size: 1.4rem; margin-bottom: 15px; font-weight: 700;">Network Segmentation</h6>
                            <p style="color: rgba(255,255,255,0.7); margin-bottom: 15px; line-height: 1.7;">Restructured network topology with proper segmentation:</p>
                            <ul style="list-style: none; padding: 0; margin: 15px 0 0 0; color: rgba(255,255,255,0.7); font-size: 0.95rem;">
                                <li style="padding: 8px 0; display: flex; align-items: start; gap: 10px;"><i class="fas fa-check-circle" style="color: #10b981; margin-top: 3px;"></i><span>Separate VLANs for each floor</span></li>
                                <li style="padding: 8px 0; display: flex; align-items: start; gap: 10px;"><i class="fas fa-check-circle" style="color: #10b981; margin-top: 3px;"></i><span>Guest network fully isolated</span></li>
                                <li style="padding: 8px 0; display: flex; align-items: start; gap: 10px;"><i class="fas fa-check-circle" style="color: #10b981; margin-top: 3px;"></i><span>Micro-segmentation for critical assets</span></li>
                            </ul>
                        </div>

                        <!-- Measure 5 -->
                        <div style="background: rgba(0,0,0,0.5); border: 2px solid rgba(16, 185, 129, 0.3); border-radius: 15px; padding: 30px; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-8px)'; this.style.borderColor='rgba(16, 185, 129, 0.6)'; this.style.boxShadow='0 15px 40px rgba(16, 185, 129, 0.3)';" onmouseout="this.style.transform='translateY(0)'; this.style.borderColor='rgba(16, 185, 129, 0.3)'; this.style.boxShadow='none';">
                            <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #10b981, #059669); border-radius: 15px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
                                <i class="fas fa-video" style="font-size: 2rem; color: #fff;"></i>
                            </div>
                            <h6 style="color: #fff; font-size: 1.4rem; margin-bottom: 15px; font-weight: 700;">Physical Security</h6>
                            <p style="color: rgba(255,255,255,0.7); margin-bottom: 15px; line-height: 1.7;">Enhanced physical access controls:</p>
                            <ul style="list-style: none; padding: 0; margin: 15px 0 0 0; color: rgba(255,255,255,0.7); font-size: 0.95rem;">
                                <li style="padding: 8px 0; display: flex; align-items: start; gap: 10px;"><i class="fas fa-check-circle" style="color: #10b981; margin-top: 3px;"></i><span>Network closet access badges</span></li>
                                <li style="padding: 8px 0; display: flex; align-items: start; gap: 10px;"><i class="fas fa-check-circle" style="color: #10b981; margin-top: 3px;"></i><span>CCTV in all IDF rooms</span></li>
                                <li style="padding: 8px 0; display: flex; align-items: start; gap: 10px;"><i class="fas fa-check-circle" style="color: #10b981; margin-top: 3px;"></i><span>Conference room port locks</span></li>
                            </ul>
                        </div>

                        <!-- Measure 6 -->
                        <div style="background: rgba(0,0,0,0.5); border: 2px solid rgba(16, 185, 129, 0.3); border-radius: 15px; padding: 30px; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-8px)'; this.style.borderColor='rgba(16, 185, 129, 0.6)'; this.style.boxShadow='0 15px 40px rgba(16, 185, 129, 0.3)';" onmouseout="this.style.transform='translateY(0)'; this.style.borderColor='rgba(16, 185, 129, 0.3)'; this.style.boxShadow='none';">
                            <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #10b981, #059669); border-radius: 15px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px;">
                                <i class="fas fa-graduation-cap" style="font-size: 2rem; color: #fff;"></i>
                            </div>
                            <h6 style="color: #fff; font-size: 1.4rem; margin-bottom: 15px; font-weight: 700;">Security Training</h6>
                            <p style="color: rgba(255,255,255,0.7); margin-bottom: 15px; line-height: 1.7;">Comprehensive employee education program:</p>
                            <ul style="list-style: none; padding: 0; margin: 15px 0 0 0; color: rgba(255,255,255,0.7); font-size: 0.95rem;">
                                <li style="padding: 8px 0; display: flex; align-items: start; gap: 10px;"><i class="fas fa-check-circle" style="color: #10b981; margin-top: 3px;"></i><span>Quarterly security awareness training</span></li>
                                <li style="padding: 8px 0; display: flex; align-items: start; gap: 10px;"><i class="fas fa-check-circle" style="color: #10b981; margin-top: 3px;"></i><span>Suspicious device reporting protocol</span></li>
                                <li style="padding: 8px 0; display: flex; align-items: start; gap: 10px;"><i class="fas fa-check-circle" style="color: #10b981; margin-top: 3px;"></i><span>Incident response drills</span></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Results After Implementation -->
                <div style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.15), rgba(37, 99, 235, 0.05)); border: 2px solid rgba(59, 130, 246, 0.4); border-radius: 20px; padding: 40px;">
                    <h5 style="color: #3b82f6; font-size: 1.8rem; margin-bottom: 30px; font-weight: 700; text-align: center;">
                        <i class="fas fa-trophy"></i> Results After Implementation
                    </h5>
                    
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 25px;">
                        <div style="text-align: center; background: rgba(0,0,0,0.4); padding: 25px; border-radius: 12px;">
                            <div style="font-size: 3rem; color: #10b981; font-weight: 900; margin-bottom: 10px;">0</div>
                            <div style="color: rgba(255,255,255,0.8); font-size: 1rem;">Attacks Since Implementation</div>
                        </div>
                        <div style="text-align: center; background: rgba(0,0,0,0.4); padding: 25px; border-radius: 12px;">
                            <div style="font-size: 3rem; color: #10b981; font-weight: 900; margin-bottom: 10px;">99.8%</div>
                            <div style="color: rgba(255,255,255,0.8); font-size: 1rem;">Port Security Coverage</div>
                        </div>
                        <div style="text-align: center; background: rgba(0,0,0,0.4); padding: 25px; border-radius: 12px;">
                            <div style="font-size: 3rem; color: #10b981; font-weight: 900; margin-bottom: 10px;">100%</div>
                            <div style="color: rgba(255,255,255,0.8); font-size: 1rem;">Employee Training Complete</div>
                        </div>
                        <div style="text-align: center; background: rgba(0,0,0,0.4); padding: 25px; border-radius: 12px;">
                            <div style="font-size: 3rem; color: #10b981; font-weight: 900; margin-bottom: 10px;">&lt;2min</div>
                            <div style="color: rgba(255,255,255,0.8); font-size: 1rem;">Threat Detection Time</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Key Takeaways -->
            <div style="margin-top: 60px; background: rgba(59, 130, 246, 0.1); border: 2px solid rgba(59, 130, 246, 0.3); border-radius: 20px; padding: 40px;">
                <h4 style="color: #3b82f6; font-size: 2rem; margin-bottom: 30px; font-weight: 700; text-align: center;">
                    <i class="fas fa-key"></i> Key Takeaways for Network Administrators
                </h4>
                
                <div style="display: grid; gap: 20px;">
                    <div style="background: rgba(0,0,0,0.4); padding: 25px; border-radius: 12px; border-left: 5px solid #3b82f6;">
                        <div style="display: flex; align-items: start; gap: 15px;">
                            <i class="fas fa-exclamation-circle" style="color: #3b82f6; font-size: 1.5rem; margin-top: 3px;"></i>
                            <div>
                                <h6 style="color: #fff; font-size: 1.2rem; margin: 0 0 10px 0; font-weight: 700;">Prevention is Cheaper Than Recovery</h6>
                                <p style="color: rgba(255,255,255,0.7); margin: 0; line-height: 1.7;">The $3.8M cost of this attack far exceeded the estimated $150K investment needed for proper security controls. Implementing port security, 802.1X, and monitoring upfront would have prevented the incident entirely.</p>
                            </div>
                        </div>
                    </div>

                    <div style="background: rgba(0,0,0,0.4); padding: 25px; border-radius: 12px; border-left: 5px solid #10b981;">
                        <div style="display: flex; align-items: start; gap: 15px;">
                            <i class="fas fa-layer-group" style="color: #10b981; font-size: 1.5rem; margin-top: 3px;"></i>
                            <div>
                                <h6 style="color: #fff; font-size: 1.2rem; margin: 0 0 10px 0; font-weight: 700;">Defense in Depth Works</h6>
                                <p style="color: rgba(255,255,255,0.7); margin: 0; line-height: 1.7;">Multiple layers of security (port security + 802.1X + monitoring + physical security) ensure that if one control fails, others provide protection. No single solution is foolproof.</p>
                            </div>
                        </div>
                    </div>

                    <div style="background: rgba(0,0,0,0.4); padding: 25px; border-radius: 12px; border-left: 5px solid #f59e0b;">
                        <div style="display: flex; align-items: start; gap: 15px;">
                            <i class="fas fa-clock" style="color: #f59e0b; font-size: 1.5rem; margin-top: 3px;"></i>
                            <div>
                                <h6 style="color: #fff; font-size: 1.2rem; margin: 0 0 10px 0; font-weight: 700;">Speed of Detection Matters</h6>
                                <p style="color: rgba(255,255,255,0.7); margin: 0; line-height: 1.7;">The 25-minute delay in detection allowed significant data exposure. With modern monitoring, automated alerts can detect MAC flooding within seconds, dramatically reducing impact.</p>
                            </div>
                        </div>
                    </div>

                    <div style="background: rgba(0,0,0,0.4); padding: 25px; border-radius: 12px; border-left: 5px solid #dc2626;">
                        <div style="display: flex; align-items: start; gap: 15px;">
                            <i class="fas fa-door-open" style="color: #dc2626; font-size: 1.5rem; margin-top: 3px;"></i>
                            <div>
                                <h6 style="color: #fff; font-size: 1.2rem; margin: 0 0 10px 0; font-weight: 700;">Physical Security is Cybersecurity</h6>
                                <p style="color: rgba(255,255,255,0.7); margin: 0; line-height: 1.7;">The attack succeeded because of weak physical access controls. Unsecured network ports in conference rooms and common areas are attack vectors that must be protected with the same rigor as digital assets.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
@keyframes shimmer {
    0%, 100% { opacity: 0.5; }
    50% { opacity: 1; }
}
</style>
    <!-- Prevention Section -->
    <section class="content-section" id="prevention" style="background: rgba(16, 185, 129, 0.05);">
        <div class="container">
            <h2 class="section-title">Prevention & Mitigation</h2>
            <p class="section-subtitle">
                Protect your network from MAC flooding attacks with proper security controls
            </p>

            <div class="content-card">
                <h3>
                    <i class="fas fa-lock"></i>
                    Port Security Configuration
                </h3>
                <p>The most effective way to prevent MAC flooding attacks:</p>

                <div class="code-block">
                    <pre><span class="code-comment"># Enter interface configuration</span>
                        Switch(config)# interface GigabitEthernet0/1

                        <span class="code-comment"># Enable port security</span>
                        Switch(config-if)# switchport mode access
                        Switch(config-if)# switchport port-security

                        <span class="code-comment"># Set maximum MAC addresses</span>
                        Switch(config-if)# switchport port-security maximum 2

                        <span class="code-comment"># Configure violation action</span>
                        Switch(config-if)# switchport port-security violation shutdown

                        <span class="code-comment"># Optional: Sticky MAC learning</span>
                        Switch(config-if)# switchport port-security mac-address sticky</pre>
                </div>
            </div>

            <div class="prevention-grid">
                <div class="prevention-card">
                    <i class="fas fa-shield-alt"></i>
                    <h4>Port Security</h4>
                    <p>Limit the number of MAC addresses allowed on each switch port</p>
                </div>
                <div class="prevention-card">
                    <i class="fas fa-user-check"></i>
                    <h4>802.1X Authentication</h4>
                    <p>Implement network access control for all devices</p>
                </div>
                <div class="prevention-card">
                    <i class="fas fa-network-wired"></i>
                    <h4>DHCP Snooping</h4>
                    <p>Prevent DHCP-based attacks and validate DHCP messages</p>
                </div>
                <div class="prevention-card">
                    <i class="fas fa-eye"></i>
                    <h4>Network Monitoring</h4>
                    <p>Use IDS/IPS systems to detect anomalous traffic patterns</p>
                </div>
                <div class="prevention-card">
                    <i class="fas fa-chart-line"></i>
                    <h4>Traffic Analysis</h4>
                    <p>Monitor MAC table entries and identify suspicious activity</p>
                </div>
                <div class="prevention-card">
                    <i class="fas fa-tools"></i>
                    <h4>Regular Audits</h4>
                    <p>Conduct regular security audits and keep firmware updated</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p><i class="fas fa-shield-alt"></i> MAC Attack Security - Professional Network Security Education</p>
            <p style="margin-top: 10px; font-size: 0.9rem;">For educational purposes only. Always implement proper security controls in production environments.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Interactive Demo Script -->
    <script>
        // Create floating particles
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 30;
            
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.animationDelay = Math.random() * 15 + 's';
                particle.style.animationDuration = (Math.random() * 10 + 10) + 's';
                particlesContainer.appendChild(particle);
            }
        }

        createParticles();

        let attackRunning = false;
        let macCount = 5;

        function generateRandomMAC() {
            const hex = '0123456789ABCDEF';
            let mac = [];
            for (let i = 0; i < 6; i++) {
                mac.push(hex.charAt(Math.floor(Math.random() * 16)) + hex.charAt(Math.floor(Math.random() * 16)));
            }
            return mac.join(':');
        }

        function updateProgress(count) {
            const percentage = Math.min((count / 200) * 100, 100);
            const progressFill = document.getElementById('progressFill');
            const macCountEl = document.getElementById('macCount');
            const percentageEl = document.getElementById('percentage');
            const statusBadge = document.getElementById('statusBadge');

            macCountEl.textContent = count;
            percentageEl.textContent = percentage.toFixed(1) + '%';
            progressFill.style.width = percentage + '%';
            progressFill.textContent = percentage.toFixed(1) + '%';

            // Update status badge
            if (count < 100) {
                statusBadge.className = 'badge bg-success';
                statusBadge.innerHTML = '✓ Normal';
            } else if (count < 150) {
                statusBadge.className = 'badge bg-warning';
                statusBadge.innerHTML = '⚠ Warning';
            } else {
                statusBadge.className = 'badge bg-danger';
                statusBadge.innerHTML = '✗ Overflowed';
            }
        }

        function addMACEntry(mac, port) {
            const macEntries = document.getElementById('macEntries');
            const entry = document.createElement('div');
            entry.className = 'mac-entry';
            entry.style.color = macCount < 150 ? 'var(--success)' : 'var(--danger)';
            entry.textContent = `[ALERT] Learned MAC: ${mac} on Port ${port}`;
            macEntries.appendChild(entry);

            // Keep only last 15 entries visible
            while (macEntries.children.length > 15) {
                macEntries.removeChild(macEntries.firstChild);
            }

            // Auto scroll to bottom
            macEntries.scrollTop = macEntries.scrollHeight;
        }

        function runAttack() {
            if (attackRunning) return;

            attackRunning = true;
            const attackBtn = document.getElementById('attackBtn');
            const macEntries = document.getElementById('macEntries');
            
            attackBtn.disabled = true;
            attackBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Attack Running...';

            macCount = 5;
            macEntries.innerHTML = '<div style="color: var(--success);">[INFO] Switch initialized - 5 legitimate entries</div>';

            const interval = setInterval(() => {
                const increment = Math.floor(Math.random() * 50) + 30;
                macCount += increment;

                // Add multiple MAC entries
                for (let i = 0; i < Math.min(increment, 5); i++) {
                    const mac = generateRandomMAC();
                    const port = Math.floor(Math.random() * 24) + 1;
                    addMACEntry(mac, port);
                }

                updateProgress(macCount);

                // Critical alerts
                if (macCount > 150 && macCount < 160) {
                    const alert = document.createElement('div');
                    alert.style.color = 'var(--danger)';
                    alert.style.fontWeight = 'bold';
                    alert.textContent = '[CRITICAL] MAC TABLE FULL - ENTERING FAIL-OPEN MODE';
                    macEntries.appendChild(alert);
                }

                if (macCount > 180 && macCount < 190) {
                    const alert = document.createElement('div');
                    alert.style.color = 'var(--danger)';
                    alert.style.fontWeight = 'bold';
                    alert.textContent = '[CRITICAL] SWITCH NOW BROADCASTING ALL TRAFFIC!';
                    macEntries.appendChild(alert);
                }

                // End attack
                if (macCount >= 200) {
                    clearInterval(interval);
                    setTimeout(() => {
                        attackRunning = false;
                        attackBtn.disabled = false;
                        attackBtn.innerHTML = '<i class="fas fa-bolt"></i> Launch MAC Flooding Attack';
                        
                        // Reset after 2 seconds
                        setTimeout(() => {
                            macCount = 5;
                            updateProgress(macCount);
                            macEntries.innerHTML = '<div style="color: var(--success);">[INFO] Switch initialized - 5 legitimate entries</div>';
                        }, 2000);
                    }, 1000);
                }
            }, 200);
        }

        // Smooth scroll for navigation links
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

        // Initialize progress bar
        updateProgress(5);
    </script>

</body>
</html>