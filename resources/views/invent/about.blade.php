<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Inventory Management</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        /* ===== CSS Variables ===== */
        :root {
            --primary-gradient: linear-gradient(135deg, #0d6efd, #6610f2);
            --secondary-gradient: linear-gradient(135deg, #ff7e5f, #feb47b);
            --accent-gradient: linear-gradient(135deg, #20c997, #198754);
            --light-gradient: linear-gradient(135deg, #f8fafc, #e2e8f0);
            --card-shadow: 0 15px 40px rgba(0,0,0,0.1);
            --hover-shadow: 0 20px 50px rgba(0,0,0,0.15);
        }

        /* ===== Base Styles ===== */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--light-gradient);
            color: #2d3748;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
        }

        /* ===== Hero Section ===== */
        .hero-section {
            text-align: center;
            margin-bottom: 4rem;
            padding-top: 2rem;
        }

        .hero-title {
            font-size: 3rem;
            font-weight: 800;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1.5rem;
            position: relative;
        }

        .hero-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: var(--primary-gradient);
            border-radius: 2px;
        }

        .hero-subtitle {
            font-size: 1.3rem;
            color: #6c757d;
            max-width: 700px;
            margin: 0 auto 2rem;
        }

        .hero-image {
            max-height: 400px;
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
        }

        .hero-image:hover {
            transform: scale(1.02);
            box-shadow: var(--hover-shadow);
        }

        /* ===== Section Styles ===== */
        .section-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            padding: 3rem;
            margin-bottom: 3rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }

        .section-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--hover-shadow);
        }

        .section-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #0d6efd;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .section-content {
            font-size: 1.1rem;
            color: #4a5568;
            line-height: 1.7;
        }

        /* ===== Feature Cards ===== */
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            border: 1px solid #f1f3f4;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--hover-shadow);
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            transition: all 0.3s ease;
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.2) rotate(5deg);
        }

        .feature-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 1rem;
        }

        .feature-description {
            color: #718096;
            line-height: 1.6;
        }

        /* ===== Mission & Vision ===== */
        .mission-vision-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .mv-card {
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
            border-left: 4px solid #0d6efd;
        }

        .mv-card:nth-child(2) {
            border-left-color: #20c997;
        }

        .mv-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--hover-shadow);
        }

        .mv-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .mv-content {
            color: #4a5568;
            font-size: 1.1rem;
            line-height: 1.7;
        }

        /* ===== Features Highlight ===== */
        .features-highlight {
            background: var(--primary-gradient);
            color: white;
            border-radius: 20px;
            padding: 4rem 3rem;
            margin-bottom: 3rem;
            text-align: center;
        }

        .features-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 3rem;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .highlight-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 2rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }

        .highlight-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.15);
        }

        .highlight-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: #ffd700;
        }

        .highlight-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .highlight-description {
            opacity: 0.9;
            line-height: 1.6;
        }

        /* ===== Team Section ===== */
        .team-section {
            text-align: center;
            margin-bottom: 4rem;
        }

        .team-title {
            font-size: 2.2rem;
            font-weight: 700;
            color: #0d6efd;
            margin-bottom: 3rem;
            position: relative;
        }

        .team-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--primary-gradient);
            border-radius: 2px;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .team-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
            border: 1px solid #f1f3f4;
        }

        .team-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--hover-shadow);
        }

        .team-avatar {
            width: 100px;
            height: 100px;
            background: var(--primary-gradient);
            border-radius: 50%;
            margin: 0 auto 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            font-weight: 600;
        }

        .team-name {
            font-size: 1.3rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 0.5rem;
        }

        .team-role {
            color: #0d6efd;
            font-weight: 500;
            margin-bottom: 1rem;
        }

        .team-bio {
            color: #718096;
            line-height: 1.6;
        }

        /* ===== Back Button ===== */
        .back-button {
            background: white;
            color: #0d6efd;
            border: 2px solid #0d6efd;
            border-radius: 50px;
            padding: 12px 35px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.2);
        }

        .back-button:hover {
            background: #0d6efd;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(13, 110, 253, 0.3);
        }

        /* ===== Animations ===== */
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

        .section-card, .mv-card, .feature-card, .team-card {
            animation: fadeInUp 0.6s ease-out;
        }

        /* ===== Responsive Design ===== */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.2rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }
            
            .section-card {
                padding: 2rem;
            }
            
            .mission-vision-grid {
                grid-template-columns: 1fr;
            }
            
            .features-highlight {
                padding: 3rem 1.5rem;
            }
            
            .team-grid {
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            }
        }

        @media (max-width: 576px) {
            .hero-title {
                font-size: 1.8rem;
            }
            
            .section-card {
                padding: 1.5rem;
            }
            
            .feature-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <!-- Hero Section -->
        <div class="hero-section">
            <h1 class="hero-title">
                <i class="bi bi-info-circle"></i> About Our Inventory Management System
            </h1>
            <p class="hero-subtitle">
                Empowering businesses with seamless inventory control and smarter stock management.
            </p>
            <img src="{{ asset('images/young-metal-workers-cooperating-with-their-manager-while-reading-reports-industrial-building.jpg') }}" 
                 alt="Inventory Team Collaboration" 
                 class="hero-image img-fluid">
        </div>

        <!-- Who We Are Section -->
        <div class="section-card">
            <h3 class="section-title">
                <i class="bi bi-people-fill"></i> Who We Are
            </h3>
            <p class="section-content">
                We are a dedicated team of innovators providing advanced solutions for modern businesses. Our platform helps you track products, manage stock efficiently, and make data-driven decisions.
            </p>
            
            <div class="feature-grid">
                <div class="feature-card">
                    <i class="bi bi-people-fill feature-icon"></i>
                    <h5 class="feature-title">Expert Team</h5>
                    <p class="feature-description">Our experienced professionals ensure reliable and innovative inventory solutions.</p>
                </div>
                
                <div class="feature-card">
                    <i class="bi bi-speedometer2 feature-icon"></i>
                    <h5 class="feature-title">Fast & Efficient</h5>
                    <p class="feature-description">Track your stock in real-time, reduce errors, and make smarter decisions quickly.</p>
                </div>
                
                <div class="feature-card">
                    <i class="bi bi-shield-check feature-icon"></i>
                    <h5 class="feature-title">Secure & Reliable</h5>
                    <p class="feature-description">We prioritize data security and system stability for uninterrupted operations.</p>
                </div>
            </div>
        </div>

        <!-- Mission & Vision Section -->
        <div class="mission-vision-grid">
            <div class="mv-card">
                <h4 class="mv-title">
                    <i class="bi bi-bullseye"></i> Our Mission
                </h4>
                <p class="mv-content">
                    Simplify and automate stock operations to boost productivity, reduce costs, and allow you to focus on business growth.
                </p>
            </div>
            
            <div class="mv-card">
                <h4 class="mv-title">
                    <i class="bi bi-eye"></i> Our Vision
                </h4>
                <p class="mv-content">
                    A future where inventory management is effortless — powered by automation, analytics, and intuitive technology.
                </p>
            </div>
        </div>

        <!-- Features Highlight Section -->
        <div class="features-highlight">
            <h3 class="features-title">Key Features</h3>
            <div class="features-grid">
                <div class="highlight-card">
                    <i class="bi bi-list-check highlight-icon"></i>
                    <h5 class="highlight-title">Real-Time Inventory</h5>
                    <p class="highlight-description">Instantly know stock levels and automate reorder alerts.</p>
                </div>
                
                <div class="highlight-card">
                    <i class="bi bi-bar-chart-line highlight-icon"></i>
                    <h5 class="highlight-title">Analytics & Reports</h5>
                    <p class="highlight-description">Make data-driven decisions with advanced reporting.</p>
                </div>
                
                <div class="highlight-card">
                    <i class="bi bi-phone highlight-icon"></i>
                    <h5 class="highlight-title">Mobile Access</h5>
                    <p class="highlight-description">Monitor inventory anytime, anywhere with mobile-friendly design.</p>
                </div>
            </div>
        </div>

        <!-- Team Section -->
        <div class="team-section">
            <h3 class="team-title">Meet Our Team</h3>
            <div class="team-grid">
                <div class="team-card">
                    <div class="team-avatar">TA</div>
                    <h5 class="team-name">Tamil Arasan</h5>
                    <div class="team-role">Founder & CEO</div>
                    <p class="team-bio">Leading the vision and strategy for innovative inventory solutions.</p>
                </div>
                
                <div class="team-card">
                    <div class="team-avatar">P</div>
                    <h5 class="team-name">Pradeesh</h5>
                    <div class="team-role">Head of Operations</div>
                    <p class="team-bio">Ensuring smooth operations and client satisfaction.</p>
                </div>
                
                <div class="team-card">
                    <div class="team-avatar">A</div>
                    <h5 class="team-name">Arun</h5>
                    <div class="team-role">Lead Developer</div>
                    <p class="team-bio">Architecting robust and scalable inventory systems.</p>
                </div>
                
                <div class="team-card">
                    <div class="team-avatar">G</div>
                    <h5 class="team-name">Gowtham</h5>
                    <div class="team-role">Co-Lead Developer</div>
                    <p class="team-bio">Building innovative features and ensuring code quality.</p>
                </div>
            </div>
        </div>

        <!-- Back Button -->
        <div class="text-center mt-5">
            <a href="{{ route('invent.dashboard') }}" class="back-button">
                <i class="bi bi-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>