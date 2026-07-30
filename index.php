<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Online Voting System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: linear-gradient(to right, #1e3c72, #2a5298);
            color: white;
        }

        /* Navbar */
        nav {
            display: flex;
            justify-content: space-between;
            padding: 15px 50px;
            background: rgba(0,0,0,0.3);
        }

        nav h1 {
            font-size: 24px;
        }

        nav ul {
            list-style: none;
            display: flex;
        }

        nav ul li {
            margin-left: 20px;
        }

        nav ul li a {
            text-decoration: none;
            color: white;
            font-weight: bold;
        }

        nav ul li a:hover {
            color: yellow;
        }

        /* Hero Section */
        .hero {
            text-align: center;
            padding: 100px 20px;
        }

        .hero h2 {
            font-size: 40px;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 18px;
            margin-bottom: 30px;
        }

        .btn {
            padding: 12px 25px;
            margin: 10px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-size: 16px;
        }

        .login-btn {
            background: #00c6ff;
            color: black;
        }

        .register-btn {
            background: #f7971e;
            color: black;
        }

        .btn:hover {
            opacity: 0.8;
        }

        /* Features */
        .features {
            display: flex;
            justify-content: space-around;
            padding: 50px 20px;
            background: white;
            color: black;
        }

        .feature-box {
            width: 30%;
            padding: 20px;
            border-radius: 10px;
            background: #f1f1f1;
            text-align: center;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }

        .feature-box h3 {
            margin-bottom: 15px;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 15px;
            background: black;
            color: white;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav>
    <h1>Online Voting</h1>
    <ul>
        <li><a href="#">Home</a></li>
        <li><a href="#">About</a></li>
        <li><a href="#">Login</a></li>
    </ul>
</nav>

<!-- Hero Section -->
<div class="hero">
    <h2>Telangana Lok Sabha Elections</h2>
    <h2>Welcome to Online Voting System</h2>
    <p>Secure, Fast and Easy way to cast your vote online</p>
<a href="login.php">
<button class="btn login-btn">Login</button>
</a>
</div>

<!-- Features Section -->
<div class="features">
    <div class="feature-box">
        <h3>Secure Voting</h3>
        <p>Your vote is safe and encrypted.</p>
    </div>

    <div class="feature-box">
        <h3>Fast Process</h3>
        <p>Vote within seconds anytime, anywhere.</p>
    </div>

    <div class="feature-box">
        <h3>Easy Access</h3>
        <p>User-friendly interface for everyone.</p>
    </div>
</div>

<!-- Footer -->
<footer>
    <p>© 2026 Online Voting System | All Rights Reserved</p>
</footer>

</body>
</html>
