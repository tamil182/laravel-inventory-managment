<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management System</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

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
            --card-shadow: 0 15px 40px rgba(0,0,0,0.1);
            --hover-shadow: 0 25px 60px rgba(0,0,0,0.15);
        }

        /* ===== Base Styles ===== */
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            color: #2d3748;
            overflow-x: hidden;
        }

        /* ===== Hero Section ===== */
        .hero {
            position: relative;
            height: 100vh;
            background: linear-gradient(135deg, rgba(13, 110, 253, 0.9), rgba(102, 16, 242, 0.9)), 
                        url("{{ asset('images/invent1.jpg') }}") center/cover no-repeat;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
            overflow: hidden;
            padding: 0 20px;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            animation: fadeInDown 1s ease;
            text-shadow: 0 4px 12px rgba(0,0,0,0.3);
            margin-bottom: 1.5rem;
            line-height: 1.2;
        }

        .hero p {
            font-size: 1.3rem;
            font-weight: 300;
            animation: fadeInUp 1.2s ease;
            text-shadow: 0 2px 8px rgba(0,0,0,0.2);
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .btn-hero {
            background: linear-gradient(135deg, #ff7e5f, #feb47b);
            color: white;
            border-radius: 50px;
            padding: 16px 45px;
            font-size: 1.1rem;
            font-weight: 600;
            transition: all 0.4s ease;
            animation: fadeInUp 1.5s ease;
            border: none;
            box-shadow: 0 10px 30px rgba(255, 126, 95, 0.4);
            text-decoration: none;
            display: inline-block;
        }

        .btn-hero:hover {
            background: linear-gradient(135deg, #feb47b, #ff7e5f);
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 15px 40px rgba(255, 126, 95, 0.6);
            color: white;
        }

        /* ===== Floating Elements ===== */
        .floating-elements {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            pointer-events: none;
        }

        .floating-element {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .floating-element:nth-child(1) {
            width: 80px;
            height: 80px;
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }

        .floating-element:nth-child(2) {
            width: 120px;
            height: 120px;
            top: 60%;
            right: 10%;
            animation-delay: 2s;
        }

        .floating-element:nth-child(3) {
            width: 60px;
            height: 60px;
            bottom: 20%;
            left: 20%;
            animation-delay: 4s;
        }

        /* ===== Keyframe Animations ===== */
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-50px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(10deg); }
        }

        /* ===== Features Section ===== */
        .features {
            padding: 100px 20px;
            background: #ffffff;
            position: relative;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #0d6efd;
            margin-bottom: 3rem;
            text-align: center;
            position: relative;
        }

        .section-title::after {
            content: '';
            width: 80px;
            height: 4px;
            background: var(--primary-gradient);
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 2px;
        }

        .feature-card {
            border: none;
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            transition: all 0.4s ease;
            padding: 2.5rem 1.5rem;
            background: white;
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--primary-gradient);
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--hover-shadow);
        }

        .feature-card:nth-child(2)::before {
            background: var(--accent-gradient);
        }

        .feature-card:nth-child(3)::before {
            background: var(--secondary-gradient);
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline-block;
            transition: all 0.4s ease;
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.2) rotate(5deg);
        }

        .feature-card h3 {
            color: #2d3748;
            margin-bottom: 1rem;
            font-weight: 600;
            font-size: 1.4rem;
        }

        .feature-card p {
            color: #718096;
            line-height: 1.6;
            font-size: 0.95rem;
        }

        /* ===== Gallery Section ===== */
        .gallery {
            padding: 100px 20px;
            background: #f8fafc;
        }

        .gallery-item {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
            transition: all 0.4s ease;
            margin-bottom: 2rem;
        }

        .gallery-item img {
            width: 100%;
            height: 280px;
            object-fit: cover;
            transition: all 0.4s ease;
        }

        .gallery-item:hover {
            transform: translateY(-8px);
            box-shadow: var(--hover-shadow);
        }

        .gallery-item:hover img {
            transform: scale(1.1);
        }

        .gallery-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0,0,0,0.8));
            color: white;
            padding: 2rem 1.5rem 1.5rem;
            transform: translateY(100%);
            transition: all 0.4s ease;
        }

        .gallery-item:hover .gallery-overlay {
            transform: translateY(0);
        }

        /* ===== CTA Section ===== */
        .cta {
            padding: 100px 20px;
            background: var(--primary-gradient);
            color: white;
            text-align: center;
        }

        .cta h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
        }

        .cta p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .btn-cta {
            background: white;
            color: #0d6efd;
            border-radius: 50px;
            padding: 16px 45px;
            font-size: 1.1rem;
            font-weight: 600;
            transition: all 0.4s ease;
            border: none;
            box-shadow: 0 10px 30px rgba(255, 255, 255, 0.3);
            text-decoration: none;
            display: inline-block;
        }

        .btn-cta:hover {
            background: #f8f9fa;
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(255, 255, 255, 0.4);
            color: #6610f2;
        }

        /* ===== Footer ===== */
        footer {
            background: #1a202c;
            color: white;
            padding: 60px 20px 30px;
            text-align: center;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
        }

        .copyright {
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #2d3748;
            color: #a0aec0;
            font-size: 0.9rem;
        }

        /* ===== Responsive Design ===== */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .hero p {
                font-size: 1.1rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .feature-card {
                margin-bottom: 2rem;
            }
        }

        @media (max-width: 576px) {
            .hero h1 {
                font-size: 2rem;
            }
            
            .btn-hero, .btn-cta {
                padding: 14px 35px;
                font-size: 1rem;
            }
        }
    </style>
</head>

<body>
    <!-- Hero Section -->
    <section class="hero">
        <div class="floating-elements">
            <div class="floating-element"></div>
            <div class="floating-element"></div>
            <div class="floating-element"></div>
        </div>
        <div class="hero-content">
            <h1><i class="bi bi-box-seam"></i> Welcome to Inventory Management</h1>
            <p><i class="bi bi-lightning-charge"></i> Manage your products, stock, and orders efficiently with our smart system.</p>
            <a href="{{ route('invent.login') }}" class="btn-hero">
                <i class="bi bi-arrow-right-circle"></i> Get Started
            </a>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <h2 class="section-title"><i class="bi bi-stars"></i> Our Key Features</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="bi bi-bar-chart-line feature-icon"></i>
                        <h3>Real-time Stock</h3>
                        <p>Monitor your inventory with live updates and avoid stockouts instantly.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="bi bi-bag-check feature-icon"></i>
                        <h3>Bulk Ordering</h3>
                        <p>Place single or bulk orders easily through a unified interface.</p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="bi bi-person-gear feature-icon"></i>
                        <h3>Manager Access</h3>
                        <p>Secure login and access control for admin, manager, and users.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="gallery">
        <div class="container">
            <h2 class="section-title"><i class="bi bi-images"></i> Our Products</h2>
            <div class="row">
                <div class="col-md-3 col-6">
                    <div class="gallery-item">
                        <img src="{{ asset('images/medium-shot-woman-with-tablet.jpg') }}" alt="Warehouse">
                        <div class="gallery-overlay">
                            <h5>Warehouse Management</h5>
                            <p>Modern inventory tracking system</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="gallery-item">
                        <img src="{{ asset('images/warehouse-managers-checking-orders-list-clipboard-taking-parcel-from-shelf-storehouse-workers-searching-product-storage-room-rack-preparing-package-dispatching.jpg') }}" alt="Inventory">
                        <div class="gallery-overlay">
                            <h5>Order Processing</h5>
                            <p>Efficient package handling</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="gallery-item">
                        <img src="{{ asset('images/storage-room-team-checking-online-orders-laptop-computer.jpg') }}" alt="Products">
                        <div class="gallery-overlay">
                            <h5>Team Collaboration</h5>
                            <p>Real-time team coordination</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="gallery-item">
                        <img src="{{ asset('images/warehouse-worker-writing-down-inventory-report-products-large-storage-area.jpg') }}" alt="Logistics">
                        <div class="gallery-overlay">
                            <h5>Inventory Reporting</h5>
                            <p>Detailed analytics and insights</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="container">
            <h2>Ready to Streamline Your Inventory?</h2>
            <p>Join our platform to manage your products and orders efficiently</p>
            <a href="{{ route('invent.register') }}" class="btn-cta">
                <i class="bi bi-arrow-right-circle me-2"></i>Create Your Account
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <p>© 2025 Inventory Management System <i class="bi bi-shield-lock"></i> All Rights Reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>