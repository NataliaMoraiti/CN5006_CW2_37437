<?php
// config.php για ρύθμιση σύνδεσης Database και των sessions


// Ρυθμίσεις MariaDB (XAMPP)

$host = "127.0.0.1";
$dbname = "university";
$user = "root";
$pass = "";

// Κωδικοί για επιλογή ρόλου
const STUDENT_CODE = "STUD2025";
const PROFESSOR_CODE = "PROF2025";

// Σύνδεση στη βάση
$conn = new mysqli($host, $user,$pass,$dbname);

// Αν αποτύχει η σύνδεση εμφανίζει μήνυμα και σταματάει
if ($conn->connect_errno) {
  die("Σφάλμα σύνδεσης στη βάση δεδομένων: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Session
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

