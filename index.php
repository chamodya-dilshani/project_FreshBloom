
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>FreshBloom - Flower Management System</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
            scroll-behavior: smooth;
        }

        body {
            background: #fff9fc;
            color: #39303a;
        }

        /* Navigation Bar */
        header {
            background: white;
            padding: 15px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 3px 15px rgba(160, 30, 90, 0.10);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo h1 {
            font-size: 28px;
            color: #b52b70;
            letter-spacing: 1px;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        nav a {
            text-decoration: none;
            color: #493b46;
            font-weight: 600;
            transition: 0.3s;
        }

        nav a:hover {
            color: #d63384;
        }

        .nav-btn {
            background: #d63384;
            color: white;
            padding: 11px 22px;
            border-radius: 25px;
        }

        .nav-btn:hover {
            background: #a91d62;
            color: white;
        }

        /* Hero Section */
        .hero {
            min-height: 550px;
            position: relative;
            display: flex;
            align-items: center;
            padding: 60px 8%;
            overflow: hidden;
        }

        /* Hero Image - Enhanced Colours */
        .hero-image {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 45%;
            filter: saturate(1.6) contrast(1.10) brightness(1.05);
            z-index: 0;
        }

        /* Image Overlay */
        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(
                90deg,
                rgba(255, 249, 252, 0.65) 0%,
                rgba(255, 249, 252, 0.30) 45%,
                rgba(255, 249, 252, 0.02) 100%
            );
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 610px;
            padding: 35px;
            background: rgba(255, 255, 255, 0.78);
            border-radius: 18px;
            box-shadow: 0 8px 30px rgba(80, 30, 55, 0.08);
        }

        .welcome {
            color: #a72b68;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .hero h1 {
            font-size: 52px;
            color: #b52b70;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .hero p {
            font-size: 17px;
            line-height: 1.8;
            margin-bottom: 28px;
            color: #554650;
        }

        .btn {
            display: inline-block;
            padding: 14px 30px;
            background: #d63384;
            color: white;
            text-decoration: none;
            border-radius: 30px;
            margin: 5px 10px 5px 0;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn:hover {
            background: #a61e62;
            transform: translateY(-3px);
        }

        .btn-outline {
            background: white;
            color: #d63384;
            border: 2px solid #d63384;
        }

        .btn-outline:hover {
            background: #d63384;
            color: white;
        }

        /* Common Sections */
        section:not(.hero) {
            padding: 70px 8%;
        }

        .section-title {
            text-align: center;
            font-size: 34px;
            color: #b52b70;
            margin-bottom: 18px;
        }

        .section-description {
            max-width: 800px;
            margin: 0 auto 35px;
            text-align: center;
            line-height: 1.8;
            color: #655661;
        }

        /* About Section */
        .about {
            background: white;
            text-align: center;
        }

        .about-content {
            max-width: 850px;
            margin: auto;
            line-height: 1.9;
            font-size: 16px;
            color: #655661;
        }

        /* Services Section */
        .services {
            background: #fff1f6;
        }

        .service-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin-top: 35px;
        }

        .service-card {
            background: white;
            padding: 35px 25px;
            text-align: center;
            border-radius: 18px;
            border-bottom: 4px solid #e9a1c1;
            box-shadow: 0 5px 20px rgba(170, 40, 100, 0.08);
            transition: 0.3s;
        }

        .service-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 10px 25px rgba(170, 40, 100, 0.15);
        }

        .service-number {
            font-size: 30px;
            font-weight: bold;
            color: #d63384;
            margin-bottom: 18px;
        }

        .service-card h3 {
            color: #b52b70;
            margin-bottom: 15px;
            font-size: 20px;
        }

        .service-card p {
            color: #655661;
            line-height: 1.7;
        }

        /* Why Choose Us */
        .why-us {
            background: white;
        }

        .why-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-top: 35px;
        }

        .why-card {
            background: #fff0f6;
            padding: 28px 18px;
            text-align: center;
            border-radius: 15px;
        }

        .why-card h3 {
            color: #b52b70;
            margin: 12px 0;
            font-size: 18px;
        }

        .why-card p {
            font-size: 14px;
            line-height: 1.7;
            color: #655661;
        }

        .why-number {
            font-size: 28px;
            color: #d63384;
            font-weight: bold;
        }

        /* Contact Section */
        .contact {
            background: #fff0f6;
            text-align: center;
        }

        .contact p {
            line-height: 1.8;
            margin: 12px 0;
            color: #655661;
        }

        /* Footer */
        footer {
            background: #a91e62;
            color: white;
            text-align: center;
            padding: 25px 15px;
        }

        footer p {
            line-height: 1.8;
        }

        /* Responsive Design */
        @media (max-width: 850px) {

            header {
                flex-direction: column;
                gap: 18px;
            }

            nav {
                flex-wrap: wrap;
                justify-content: center;
                gap: 15px;
            }

            .hero {
                min-height: 520px;
            }

            .hero h1 {
                font-size: 42px;
            }

            .service-container {
                grid-template-columns: 1fr 1fr;
            }

            .why-container {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 550px) {

            nav {
                gap: 12px;
            }

            nav a {
                font-size: 13px;
            }

            .hero {
                min-height: 520px;
                padding: 35px 5%;
            }

            .hero-content {
                padding: 25px 20px;
            }

            .hero h1 {
                font-size: 35px;
            }

            .hero p {
                font-size: 15px;
            }

            .service-container,
            .why-container {
                grid-template-columns: 1fr;
            }

            .section-title {
                font-size: 28px;
            }
        }
    </style>
</head>

<body>

<!-- Navigation Bar -->
<header>

    <div class="logo">
        <h1>FreshBloom</h1>
    </div>

    <nav>
        <a href="index.php">Home</a>
        <a href="#about">About</a>
        <a href="#services">Services</a>
        <a href="#contact">Contact</a>
        <a href="login.php" class="nav-btn">Login</a>
        <a href="register.php" class="nav-btn">Register</a>
    </nav>

</header>

<!-- Hero Section -->
<section class="hero">

    <img src="photo/home.jpg"
         alt="Fresh Flowers"
         class="hero-image">

    <div class="hero-content">

        <div class="welcome">Welcome to FreshBloom</div>

        <h1>Fresh Flowers,<br>Fresh Beginnings!</h1>

        <p>
            A Web-Based Flower Shop and Supplier Management System.
            Manage flower products, inventory, supplier orders,
            customer orders and sales through one convenient platform.
        </p>

        <a href="login.php" class="btn">Login</a>

        <a href="register.php" class="btn btn-outline">
            Get Started
        </a>

    </div>

</section>

<!-- About Section -->
<section class="about" id="about">

    <h2 class="section-title">About FreshBloom</h2>

    <p class="about-content">
        FreshBloom connects flower suppliers, flower shop owners
        and customers through one convenient online platform.
        It helps manage flower availability, purchase orders,
        customer orders, sales, inventory and flower wastage efficiently.
    </p>

</section>

<!-- Services Section -->
<section class="services" id="services">

    <h2 class="section-title">Our Services</h2>

    <p class="section-description">
        FreshBloom provides useful management facilities
        for everyone involved in the flower business.
    </p>

    <div class="service-container">

        <div class="service-card">

            <div class="service-number">01</div>

            <h3>Flower Management</h3>

            <p>
                Manage flower products, categories, prices
                and available stock easily.
            </p>

        </div>

        <div class="service-card">

            <div class="service-number">02</div>

            <h3>Order Management</h3>

            <p>
                Manage supplier purchase orders and
                customer orders conveniently.
            </p>

        </div>

        <div class="service-card">

            <div class="service-number">03</div>

            <h3>Reports & Sales</h3>

            <p>
                Record daily sales, monitor inventory
                and view useful business reports.
            </p>

        </div>

    </div>

</section>

<!-- Why Choose Us -->
<section class="why-us">

    <h2 class="section-title">Why Choose FreshBloom?</h2>

    <p class="section-description">
        A convenient platform designed to make flower
        business management easier and more organized.
    </p>

    <div class="why-container">

        <div class="why-card">

            <div class="why-number">01</div>

            <h3>Easy Management</h3>

            <p>
                Manage daily business activities easily.
            </p>

        </div>

        <div class="why-card">

            <div class="why-number">02</div>

            <h3>Strong Connection</h3>

            <p>
                Connect suppliers and flower shop owners.
            </p>

        </div>

        <div class="why-card">

            <div class="why-number">03</div>

            <h3>Stock Monitoring</h3>

            <p>
                Monitor flower availability and stock levels.
            </p>

        </div>

        <div class="why-card">

            <div class="why-number">04</div>

            <h3>Better Business</h3>

            <p>
                Improve business planning with reports.
            </p>

        </div>

    </div>

</section>

<!-- Contact Section -->
<section class="contact" id="contact">

    <h2 class="section-title">Contact Us</h2>

    <p>
        Have questions about FreshBloom?
        We are happy to hear from you.
    </p>

    <p>
        FreshBloom - Flower Shop and Supplier Management System
    </p>

    <a href="login.php" class="btn">Get in Touch</a>

</section>

<!-- Footer -->
<footer>

    <p>
        © 2026 FreshBloom. All Rights Reserved.
    </p>

    <p>
        Flower Shop and Supplier Management System
    </p>

</footer>

</body>
</html>
