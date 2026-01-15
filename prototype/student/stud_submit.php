<?php
// stud_submit.php Σελίδα για υποβολή εργασιών φοιτητών

require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . "/../includes/auth.php";

require_role("student");

$student_id = (int)$_SESSION["user_id"];
$assignment_id = (int)($_GET["assignment_id"] ?? $_POST["assignment_id"] ?? 0);

$error = "";
$success = "";

// Έλεγχος: ο φοιτητής μπορεί να υποβάλει μόνο assignments από enrolled courses
$stmt = $conn->prepare("
  SELECT a.id, a.title, c.title AS course_title, c.course_code
  FROM assignments a
  JOIN courses c ON c.id = a.course_id
  JOIN enrollments e ON e.course_id = c.id
  WHERE a.id = ? AND e.student_id = ?
");
$stmt->bind_param("ii", $assignment_id, $student_id);
$stmt->execute();
$assignment = $stmt->get_result()->fetch_assoc();
$stmt->close();


if (!$assignment) {
  forbidden_action("Δεν έχεις πρόσβαση σε αυτή την εργασία.");
}

// Έλεγχος: αν υπάρχει ήδη submission (μία υποβολή ανά εργασία)
$stmt = $conn->prepare("SELECT id, stored_filename, file_path FROM submissions WHERE assignment_id=? AND student_id=?");
$stmt->bind_param("ii", $assignment_id, $student_id);
$stmt->execute();
$existing = $stmt->get_result()->fetch_assoc();
$stmt->close();


if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $note = trim($_POST["submission_text"] ?? "");

  if (!isset($_FILES["submission_file"]) || $_FILES["submission_file"]["error"] !== UPLOAD_ERR_OK) {
    $error = "Πρόβλημα στο ανέβασμα αρχείου.";
  } else {
    $allowedExt = ["pdf", "docx", "zip"];
    $maxBytes = 10 * 1024 * 1024; // 10MB

    $tmp  = $_FILES["submission_file"]["tmp_name"];
    $orig = $_FILES["submission_file"]["name"];
    $size = (int)$_FILES["submission_file"]["size"];
    $ext  = strtolower(pathinfo($orig, PATHINFO_EXTENSION));

    // Έλεγχοι αρχείου  

    if (!in_array($ext, $allowedExt, true)) {
      $error = "Μη επιτρεπτός τύπος αρχείου. Επιτρέπονται: pdf, docx, zip.";
    } elseif ($size > $maxBytes) {
      $error = "Το αρχείο είναι πολύ μεγάλο (max 10MB).";
    } elseif (in_array($ext, ["php","phtml","php3","php4","php5","php7","phps"], true)) {
      $error = "Μη επιτρεπτός τύπος αρχείου.";
    } else {
      $finfo = new finfo(FILEINFO_MIME_TYPE);
      $mime = $finfo->file($tmp);

      // Αποθήκευση αρχείου
      $stored = bin2hex(random_bytes(16)) . "." . $ext;

      $uploadDir = __DIR__ . "/../../uploads/submissions/";
      if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
      }

      $destPath = $uploadDir . $stored;


      if (!move_uploaded_file($tmp, $destPath)) {
        $error = "Αποτυχία αποθήκευσης αρχείου.";
      } else {
        $filePath = "uploads/submissions/" . $stored;

        if ($existing) {
          $oldFull = __DIR__ . "/../../" . $existing["file_path"];
          if (is_file($oldFull)) {
            @unlink($oldFull);
          }

          $stmt = $conn->prepare("
            UPDATE submissions
            SET submission_text=?, original_filename=?, stored_filename=?, file_path=?, mime_type=?, file_size=?, submitted_at=CURRENT_TIMESTAMP
            WHERE id=?
          ");
          $stmt->bind_param("sssssii", $note, $orig, $stored, $filePath, $mime, $size, $existing["id"]);
          $stmt->execute();
          $stmt->close();

          $success = "Η υποβολή ενημερώθηκε επιτυχώς.";
        } else {
          $stmt = $conn->prepare("
            INSERT INTO submissions (assignment_id, student_id, submission_text, original_filename, stored_filename, file_path, mime_type, file_size)
            VALUES (?,?,?,?,?,?,?,?)
          ");
          $stmt->bind_param("iisssssi", $assignment_id, $student_id, $note, $orig, $stored, $filePath, $mime, $size);
          $stmt->execute();
          $stmt->close();

          $success = "Η υποβολή ολοκληρώθηκε επιτυχώς.";
        }
      }
    }
  }
}

$page_title = "Υποβολή Εργασίας";
include __DIR__ . "/../includes/header.php";
?>

<main class="dashboard-main">

  <div class="section-card">
    <h2>Υποβολή Εργασίας</h2>
    <p class="text-muted">
      Μάθημα: <strong><?= htmlspecialchars($assignment["course_code"] . " - " . $assignment["course_title"]) ?></strong><br>
      Εργασία: <strong><?= htmlspecialchars($assignment["title"]) ?></strong>
    </p>

    <?php if ($error): ?>
      <p style="color:#b00020;"><strong><?= htmlspecialchars($error) ?></strong></p>
    <?php endif; ?>
    <?php if ($success): ?>
      <p style="color:#1f7a3a;"><strong><?= htmlspecialchars($success) ?></strong></p>
      <p><a class="btn" href="stud_assignments.php">Επιστροφή στις εργασίες</a></p>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
      <input type="hidden" name="assignment_id" value="<?= (int)$assignment_id ?>">

      <label>Σχόλιο (προαιρετικό)</label><br>
      <textarea name="submission_text" rows="4" style="width:100%; max-width:720px;"></textarea><br><br>

      <label>Αρχείο εργασίας (pdf/docx/zip)</label><br>
      <input type="file" name="submission_file" required><br><br>

      <button class="btn secondary" type="submit">Ανέβασμα</button>
      <a class="btn gray" href="stud_assignments.php" style="margin-left:8px;">Άκυρο</a>
    </form>
  </div>

</main>

<?php include __DIR__ . "/../includes/footer.php"; ?>
