<?php require 'db.php'; ?>
<!DOCTYPE html>
<html>

<head>
    <title>booknest</title>
    <style>
        .h1 { text-align: center; font-size: 36px; color: #333; }
        body { font-family: sans-serif; margin: 0px; padding: 0px; background-color: #E6E6FA; }
        nav { background-color: #191970; color: white; padding: 15px; text-align: center; }
        nav ul { list-style: none; padding: 0; margin: 0; display: flex; justify-content: center; }
        nav ul li { margin: 0 15px; }
        nav ul li a:hover { color: gainsboro; }
        nav ul li a { color: white; text-decoration: none; font-size: 18px; font-weight: bold; transition: color 0.3s ease-in-out; }
        .container { max-width: 1200px; margin: auto; padding: 20px; }
        .quantity:hover { margin-bottom: 10px; border: black(0, 0, 1); }
        .book-section { display: flex; flex-wrap: wrap; gap: 20px; justify-content: center; }
        .book { background: white; padding: 15px 20px; border-radius: 5px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); width: 190px; text-align: center; }
        .book img { max-width: 83%; height: auto; border-radius: 3px; }
        .footer { text-align: center; padding: 10px; background: #191970; color: white; margin-top: 20px; font-size: x-large; padding: 20px 10px; line-height: 1.6; }
        .footer .social-links { margin-top: 10px; }
        .footer .social-links a { margin: 0 10px; color: white; text-decoration: none; font-size: x-large; transition: color 3ms ease-in-out; }
        .footer .social-links a:hover { margin: 0 10px; color: ghostwhite; text-decoration: none; font-size: medium; }
        .footer .social-links img { width: 24px; height: 24px; margin: 0 5px; vertical-align: middle; border-radius: 5px; }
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
            <h1 align="center" class="h1">welcome to the BookNest </h1>
            <div class="book-section">
                <?php
                // Fetch books from the database
                try {
                    $stmt = $pdo->query("SELECT * FROM books");
                    while ($b = $stmt->fetch()):
                        // Fallback in case table isn't created yet or we can't connect,
                        // but with sqlite this shouldn't fail if we ran setup_db.php
                ?>
                <div class="book">
                    <img src="<?= htmlspecialchars($b['image']) ?>" alt="<?= htmlspecialchars($b['title']) ?>" class="book img">
                    <h3><?= htmlspecialchars($b['title']) ?></h3>
                    <p>Author: <?= htmlspecialchars($b['author']) ?></p>
                    <label for="quantity">quantity</label>
                    <input type="number" min="1" value="1" class="quantity">
                    <button onclick="buyBook(this)">Buy Now</button>
                </div>
                <?php
                    endwhile;
                } catch(Exception $e) {
                    echo "<p>Please ensure you run setup_db.php first to initialize the database.</p>";
                }
                ?>
            </div>

            <div>
                <script>
                    function buyBook(btn) {
                        let quantity = btn.previousElementSibling.value;
                        alert("You have purchased " + quantity + " copies of " + btn.parentElement.querySelector("h3").textContent);
                    }
                </script>
            </div>
    </header>
    <div class="footer">
        &copy; 2025 Book Haven. All rights reserved.
        <h2>BookNest</h2>
        <div class="social-links">
            <a href="https://www.instagram.com/"><img src="instagram.jpeg" alt="intagram">instagram</a>
            <a href="https://www.youtube.com"><img src="youtube.png" alt="youtube">youtube</a>
            <a href="https://www.twitter.com"><img src="twitter.png" alt="teitter">twitter</a>
        </div>
    </div>
</body>

</html>
