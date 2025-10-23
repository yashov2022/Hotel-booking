<?php
// --- Database Connection Details ---
$host = 'localhost';
$db   = 'hotel';
$user = 'root';       // default for MySQL Workbench (change if different)
$pass = '';           // enter your MySQL password here
$charset = 'utf8mb4';

// --- Connect to MySQL ---
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (Exception $e) {
    die("Database connection failed: " . $e->getMessage());
}

// --- Get Form Data ---
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$room = $_POST['room'] ?? '';
$checkin = $_POST['checkin'] ?? '';
$checkout = $_POST['checkout'] ?? '';
$notes = $_POST['notes'] ?? '';

// --- Validate ---
if (!$name || !$email || !$room || !$checkin || !$checkout) {
    die("Please fill all required fields.");
}

// --- Insert Data into Database ---
$sql = "INSERT INTO bookings (name, email, room, checkin, checkout, notes)
        VALUES (:name, :email, :room, :checkin, :checkout, :notes)";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':name' => $name,
    ':email' => $email,
    ':room' => $room,
    ':checkin' => $checkin,
    ':checkout' => $checkout,
    ':notes' => $notes
]);

// --- Redirect to Thank You Page ---
header("Location: thankyou.html");
exit;
?>
