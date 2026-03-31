<?php
require 'db.php';

$pdo->exec("CREATE TABLE IF NOT EXISTS books (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    author TEXT NOT NULL,
    image TEXT NOT NULL,
    price REAL DEFAULT 9.99
)");

$pdo->exec("CREATE TABLE IF NOT EXISTS contacts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    email TEXT NOT NULL,
    message TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)");

$books = [
    ['title' => 'The 7 Habits of Highly Effective People', 'author' => 'Stephen R. Covey', 'image' => 'books/img1.jpeg'],
    ['title' => 'The Power of Now', 'author' => 'Eckhart Tolle', 'image' => 'books/img2.jpeg'],
    ['title' => 'Atomic Habits', 'author' => 'James Clear', 'image' => 'books/img3.jpeg'],
    ['title' => 'Self Improvement', 'author' => 'James Clear', 'image' => 'books/img5.jpeg'],
    ['title' => 'The Magic of Thinking Big', 'author' => 'David J. Schwartz', 'image' => 'books/img6.jpeg'],
    ['title' => 'Top 100 Self Improvement Books', 'author' => 'David J. Schwartz', 'image' => 'books/img7.jpeg'],
    ['title' => 'Power', 'author' => 'Robert Greene', 'image' => 'books/img8.png'],
    ['title' => 'Be Your Future Self Now', 'author' => 'Dr. Benjamin Hardy', 'image' => 'books/img4.jpeg'],
];

$stmt = $pdo->prepare("SELECT COUNT(*) FROM books");
$stmt->execute();
if ($stmt->fetchColumn() == 0) {
    $insert = $pdo->prepare("INSERT INTO books (title, author, image) VALUES (?, ?, ?)");
    foreach ($books as $b) {
        $insert->execute([$b['title'], $b['author'], $b['image']]);
    }
    echo "Database setup complete and populated.\n";
} else {
    echo "Database already setup.\n";
}
?>
