<?php
// Database connection settings - update as needed
$host = 'localhost';
$db   = 'your_database';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

// Set up PDO connection
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
  PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
  $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
  die("DB connection failed: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  
  $masterId = !empty($_POST['master_id']) ? intval($_POST['master_id']) : null;
  $name = trim($_POST['name']);
  $description = trim($_POST['description']);
  
  $transactionId = !empty($_POST['transaction_id']) ? intval($_POST['transaction_id']) : null;
  $amount = floatval($_POST['amount']);
  $date = $_POST['date']; // Validate date format as needed

  try {
    $pdo->beginTransaction();

    // Master table insert or update
    if ($masterId) {
      $stmt = $pdo->prepare("UPDATE master SET name = :name, description = :description WHERE id = :id");
      $stmt->execute([':name'=>$name, ':description'=>$description, ':id'=>$masterId]);
    } else {
      $stmt = $pdo->prepare("INSERT INTO master (name, description) VALUES (:name, :description)");
      $stmt->execute([':name'=>$name, ':description'=>$description]);
      $masterId = $pdo->lastInsertId();
    }

    // Transaction table insert or update
    if ($transactionId) {
      $stmt = $pdo->prepare("UPDATE transaction SET amount = :amount, date = :date, master_id = :master_id WHERE id = :id");
      $stmt->execute([':amount'=>$amount, ':date'=>$date, ':master_id'=>$masterId, ':id'=>$transactionId]);
    } else {
      $stmt = $pdo->prepare("INSERT INTO transaction (amount, date, master_id) VALUES (:amount, :date, :master_id)");
      $stmt->execute([':amount'=>$amount, ':date'=>$date, ':master_id'=>$masterId]);
    }

    $pdo->commit();
    echo "Master and transaction records saved successfully.";
  } catch (Exception $e) {
    $pdo->rollBack();
    echo "Error: " . $e->getMessage();
  }
} else {
  echo "Invalid request.";
}
