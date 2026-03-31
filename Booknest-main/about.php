<!DOCTYPE html>
<html>
<head>
    <title>booknest - About Us</title>
    <style>
        body { font-family: sans-serif; margin: 0; padding: 0; background-color: #E6E6FA; color: #333; }
        nav { background-color: #191970; color: white; padding: 15px; text-align: center; }
        nav ul { list-style: none; padding: 0; margin: 0; display: flex; justify-content: center; }
        nav ul li { margin: 0 15px; }
        nav ul li a:hover { color: gainsboro; }
        nav ul li a { color: white; text-decoration: none; font-size: 18px; font-weight: bold; transition: color 0.3s ease-in-out; }
        .container { max-width: 800px; margin: auto; padding: 40px; text-align: center; }
        .container ul { list-style: none; padding: 0; margin: 0; display: flex; justify-content: center; flex-wrap: wrap; flex-direction: column;}
        h2 { font-size: 32px; margin-bottom: 20px; }
        p { font-size: 18px; line-height: 1.6; }
        .about-image { max-width: 100%; height: auto; border-radius: 10px; margin: 20px 0; }
        .footer { text-align: center; padding: 10px; background: #191970; color: white; margin-top: 20px; font-size: x-large; padding: 20px 10px; line-height: 1.6; }
        .footer .social-links { margin-top: 10px; }
        .footer .social-links a:hover { margin: 0 10px; color: ghostwhite; text-decoration: none; font-size: medium; }
        .footer .social-links a { margin: 0 10px; color: white; text-decoration: none; font-size: 30px; transition: color 3ms ease-in-out; }
        .footer .social-links img { width: 24px; height: 24px; margin: 0 5px; vertical-align: middle; border-radius: 5px; }
    </style>
</head>

<body>
    <header>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="services.php">Services</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </nav>
        <hr>
    </header>
    <section class="container">
        <h1>About Us</h1>
        <p>welcome to<strong> BookNest </strong>, your go-to destination for the best self-improvement books to help you
            unlock your full potential. Our mission is simple: to inspire, empower, and guide you on your personal
            growth journey through the power of reading.
        </p>
        <p>
            At<strong> BookNest</strong>, we believe that the right book can be a transformative tool, offering fresh
            perspectives, practical strategies, and invaluable insights that lead to lasting change. Whether you're
            looking to enhance your productivity, boost your mindset, develop new habits, or overcome obstacles, we've
            curated a collection of books that will support and motivate you every step of the way.
        </p>

        <img src="about.jpeg" class="about-image">
        <br>
        <p>From timeless classics to modern bestsellers, our carefully selected titles cover a wide range of topics in
            self-development, including:
        </p>
        <ul>
            <li>Personal Growth & Motivation</li>
            <li>Productivity & Time Management</li>
            <li>Leadership & Success</li>
            <li>Confidence & Self-Worth</li>
        </ul>
    </section>
    <div class="footer">
        &copy; 2025 Book Haven. All rights reserved.
        <h2>BookNest</h2>
        <div class="social-links">
            <a href="https://www.instagram.com"><img src="instagram.jpeg" alt="intagram">instagram</a>
            <a href="https://www.youtube.com"><img src="youtube.png" alt="youtube">youtube</a>
            <a href="https://www.twitter.com"><img src="twitter.png" alt="twitter">twitter</a>
        </div>
    </div>
</body>
</html>
