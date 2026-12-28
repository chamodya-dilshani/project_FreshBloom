
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FreshBloom - Flower Management System</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        
        body {
            background: #fff9fb;
            color: #333;
        }

        header {
            background: white;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #d63384;
        }

        nav a {
            text-decoration: none;
            color: #444;
            margin-left: 25px;
            font-weight: bold;
        }

        nav a:hover {
            color: #d63384;
        }

        .hero {
            min-height: 500px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 50px 20px;
            background: linear-gradient(135deg, #ffe4ef, #fff5f8);
        }

        .hero-content {
            max-width: 750px;
        }

        .hero h1 {
            font-size: 48px;
            color: #b52b70;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 18px;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .btn {
            display: inline-block;
            padding: 13px 28px;
            background: #d63384;
            color: white;
            text-decoration: none;
            border-radius: 25px;
            margin: 8px;
            font-weight: bold;
        }

        .btn:hover {
            background: #a61e62;
        }

        .about {
            padding: 60px 10%;
            text-align: center;
        }

        .about h2 {
            color: #b52b70;
            margin-bottom: 20px;
            font-size: 30px;
        }

        .about p {
            max-width: 800px;
            margin: auto;
            line-height: 1.8;
        }

        footer {
            background: #b52b70;
            color: white;
            text-align: center;
            padding: 20px;
        }

        .logo img {
             width: 100px;
             height: auto;
            display: block;
        }

        @media (max-width: 600px) {
            header {
                flex-direction: column;
                gap: 15px;
            }

            nav a {
                margin: 0 8px;
            }

            .hero h1 {
                font-size: 34px;
            }
        }
    </style>
</head>

<body>

<header>
    <h1> FreshBloom</h1>
    <nav>
        <a href="index.php">Home</a>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    </nav>
</header>

<section class="hero">
    <div class="hero-content">
        <h1>Welcome to FreshBloom!</h1>

        <p>
            A Web-Based Flower Shop and Supplier Management System.
            Manage flower products, inventory, orders and sales
            through one convenient platform.
        </p>

        <a href="login.php" class="btn">Login</a>
        <a href="register.php" class="btn">Get Started</a>
    </div>
</section>

<section class="about">
    <h2>About FreshBloom</h2>

    <p>
        FreshBloom connects flower suppliers, flower shop owners
        and customers. It helps manage flower availability,
        purchase orders, customer orders, sales, inventory
        and flower wastage efficiently.
    </p>
</section>

<footer>
    <p>© 2026 FreshBloom. All Rights Reserved.</p>
</footer>

</body>
</html>
