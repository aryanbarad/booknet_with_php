<!DOCTYPE html>
<html>
<head>
    <title>booknest - Services</title>
    <style>
        body { font-family: sans-serif; margin: 0; padding: 0; background-color: #E6E6FA; }
        nav { background-color: #191970; color: white; padding: 15px; text-align: center; }
        nav ul { list-style: none; padding: 0; margin: 0; display: flex; justify-content: center; }
        nav ul li { margin: 0 15px; }
        nav ul li a:hover { color: gainsboro; }
        nav ul li a { color: white; text-decoration: none; font-size: 18px; font-weight: bold; transition: color 0.3s ease-in-out; }
        .container { max-width: 1200px; margin: auto; padding: 20px; text-align: center; }
        .service { background: white; padding: 20px; border-radius: 5px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); margin: 20px; }
        .service:hover { background: #FFFACD; }
        .footer { text-align: center; padding: 10px; background: #191970; color: white; margin-top: 20px; font-size: x-large; padding: 20px 10px; line-height: 1.6; }
        .footer .social-links { margin-top: 10px; }
        .footer .social-links a:hover { margin: 0 10px; color: ghostwhite; text-decoration: none; font-size: medium; }
        .footer .social-links a { margin: 0 10px; color: white; text-decoration: none; font-size: 30px; transition: color 3ms ease-in-out; }
        .footer .social-links img { width: 24px; height: 24px; margin: 0 5px; vertical-align: middle; border-radius: 5px; }
    </style>
</head>
<body>
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="services.php">Services</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>
    </nav>
    <hr>
    
    <div class="container">
        <h1>Our Services</h1>
        
        <div class="service">
            <h2>Online Bookstore</h2>
            <p>Purchase your favorite books from our extensive collection and get them delivered to your doorstep.</p>
        </div>

        <div class="service">
            <h2>Book Recommendations</h2>
            <p>Get personalized book suggestions based on your interests and reading history.</p>
        </div>

        <div class="service">
            <h2>eBook & Audiobook Access</h2>
            <p>Enjoy digital and audio versions of your favorite books anytime, anywhere.</p>
        </div>

        <div class="service">
            <h2>Membership & Discounts</h2>
            <p>Become a member to enjoy exclusive discounts and early access to new releases.</p>
        </div>
    </div>
    
    <div class="footer">
        &copy; 2025 BookNest. All rights reserved.
        <h2>BookNest</h2>
        <div class="social-links">
            <a href="https://www.instagram.com/"><img src="instagram.jpeg" alt="intagram">instagram</a>
            <a href="https://www.youtube.com"><img src="youtube.png" alt="youtube">youtube</a>
            <a href="https://www.twitter.com"><img src="twitter.png" alt="teitter">twitter</a>
        </div>
    </div>
</body>
</html>
