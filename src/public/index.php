<?php
$servername = "localhost";
$username = "root";
$password = "060602Lui";

try {
  $conn = new PDO("mysql:host=$servername;dbname=mul2025", $username, $password);
  // set the PDO error mode to exception
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$statement = $conn->query("SELECT * FROM children");
$result = $statement->fetchAll();

  echo json_encode($result);
} catch(PDOException $e) {
  echo "Connection failed: " . $e->getMessage();
}
?>
