<?php
require 'db.php';
$message_status = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';

    if (!empty($name) && !empty($email) && !empty($message)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
            if ($stmt->execute([$name, $email, $message])) {
                $message_status = "<p style='color: green; font-weight: bold;'>Thank you! Your message has been sent.</p>";
            } else {
                $message_status = "<p style='color: red; font-weight: bold;'>Sorry, there was an error sending your message.</p>";
            }
        } catch(Exception $e) {
            $message_status = "<p style='color: red; font-weight: bold;'>Database error: Please run setup_db.php first.</p>";
        }
    } else {
        $message_status = "<p style='color: red; font-weight: bold;'>Please fill all fields.</p>";
    }
}
?>
<html>
<head>
    <title>booknest-contact us</title>
    <style>
        body { background-color: #E6E6FA; font-family: sans-serif; margin: 0; }
        nav { background-color: #191970; color: white; padding: 15px; text-align: center; }
        nav ul { list-style: none; padding: 0; margin: 0; display: flex; justify-content: center; }
        nav ul li { margin: 0 15px; }
        nav ul li a:hover { color: gainsboro; }
        nav ul li a { color: white; text-decoration: none; font-size: 18px; font-weight: bold; transition: color 0.3s ease-in-out; }
        .footer { text-align: center; padding: 10px; background: #191970; color: white; margin-top: 20px; font-size: x-large; padding: 20px 10px; line-height: 1.6; }
        .footer .social-links { margin-top: 10px; }
        .footer .social-links a:hover { margin: 0 10px; color: ghostwhite; text-decoration: none; font-size: smaller; }
        .footer .social-links a { margin: 0 10px; color: white; text-decoration: none; font-size: 30px; transition: color 3ms ease-in-out; }
        .footer .social-links img { width: 24px; height: 24px; margin: 0 5px; vertical-align: middle; border-radius: 5px; }
        .container { max-width: 800px; margin: auto; padding: 20px; text-align: center; }
        .contact-form { background: white; padding: 20px; border-radius: 5px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); margin: 20px; }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button:hover { background-color: #3b82f6; }
        button { background-color: #2563eb; border: none; color: white; padding: 10px 20px; text-align: center; text-decoration: none; display: inline-block; font-size: 16px; margin: 4px 2px; cursor: pointer; border-radius: 5px; transition: background-color 0.3s ease-in-out; }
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

        <div class="container">
            <h1>Contact Us</h1>
            <?= $message_status ?>
            <div class="contact-form">
                <form method="POST" action="contact.php">
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" required>

                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>

                    <label for="message">Message:</label>
                    <textarea id="message" name="message" rows="5" required></textarea>

                    <button type="submit">Send Message</button>
                </form>
            </div>
        </div>
        <div class="footer">
            &copy; 2025 Book Haven. All rights reserved.
            <h2>BookNest</h2>
            <div class="social-links">
                <a href="https://www.instagram.com/"><img src="instagram.jpeg" alt="intagram">instagram</a>
                <a href="https://www.youtube.com"><img src="youtube.png" alt="youtube">youtube</a>
                <a href="https://www.twitter.com"><img src="twitter.png" alt="teitter">twitter</a>
            </div>
        </div>
    </header>
</body>
</html>
