<?php
// download_submission.php από καθηγητή για λήψη υποβολής εργασίας

require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . "/../includes/auth.php";


// Έλεγχος ρόλου καθηγητή
require_role("professor");

$professor_id = (int)$_SESSION["user_id"];
$submission_id = (int)($_GET["id"] ?? 0);

// Ανάκτηση διαδρομής αρχείου υποβολής από τη βάση δεδομένων
$stmt = $conn->prepare("
  SELECT s.original_filename, s.file_path, s.mime_type
  FROM submissions s
  JOIN assignments a ON a.id = s.assignment_id
  JOIN courses c ON c.id = a.course_id
  WHERE s.id = ? AND c.professor_id = ?
");
$stmt->bind_param("ii", $submission_id, $professor_id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Έλεγχος αν βρέθηκε η υποβολή
if (!$row) {
  http_response_code(404);
  exit("Not found");
}


$relativePath = $row["file_path"];

$projectRoot = realpath(__DIR__ . "/../../");
if (!$projectRoot) {
  http_response_code(500);
  exit("Server path error");
}

// Ασφαλής κατασκευή πλήρους διαδρομής αρχείου
$fullPath = realpath($projectRoot . "/" . $relativePath);
if (!$fullPath || !is_file($fullPath)) {
  http_response_code(404);
  exit("File missing");
}

// Έλεγχος ότι το αρχείο βρίσκεται μέσα στον επιτρεπτό φάκελο υποβολών
$allowedBase = realpath($projectRoot . "/uploads/submissions");
if ($allowedBase && strpos($fullPath, $allowedBase) !== 0) {
  http_response_code(403);
  exit("Forbidden Action");
}

// Αποστολή αρχείου για λήψη
header("Content-Type: " . (!empty($row["mime_type"]) ? $row["mime_type"] : "application/octet-stream"));
header('Content-Disposition: attachment; filename="' . basename($row["original_filename"]) . '"');
header("Content-Length: " . filesize($fullPath));
readfile($fullPath);
exit;
