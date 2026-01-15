<?php
// prof_grade.php Σελίδα για βαθμολόγηση υποβολών των φοιτητών από καθηγητές

require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . "/../includes/auth.php";

require_role("professor");

$professor_id = (int)$_SESSION["user_id"];
$submission_id = (int)($_GET["submission_id"] ?? $_POST["submission_id"] ?? 0);

if ($submission_id <= 0) {
  $page_title = "Βαθμολόγηση";
  include __DIR__ . "/../includes/header.php";
  echo '<main class="dashboard-main">
          <div class="section-card">
            <h2>Βαθμολόγηση</h2>
            <p class="text-muted">Δεν υπάρχει υποβολή για βαθμολόγηση.</p>
            <a class="btn" href="../pages/dashboard.php">Επιστροφή στο Dashboard.</a>
          </div>
        </main>';
  include __DIR__ . "/../includes/footer.php";
  exit;
}


$error = "";
$success = "";

// Φέρνουμε submission info μόνο αν ανήκει σε course του καθηγητή
$stmt = $conn->prepare("
  SELECT
    s.id AS submission_id,
    s.submitted_at,
    s.original_filename,
    s.submission_text,
    u.full_name AS student_name,
    a.title AS assignment_title,
    c.course_code,
    c.title AS course_title,
    g.grade_value
  FROM submissions s
  JOIN users u ON u.id = s.student_id
  JOIN assignments a ON a.id = s.assignment_id
  JOIN courses c ON c.id = a.course_id
  LEFT JOIN grades g ON g.submission_id = s.id
  WHERE s.id = ? AND c.professor_id = ?
");
$stmt->bind_param("ii", $submission_id, $professor_id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Αν δεν βρέθηκε ή δεν έχει πρόσβαση
if (!$data) {
  $page_title = "Βαθμολόγηση";
  include __DIR__ . "/../../includes/header.php";
  echo '<main class="dashboard-main">
          <div class="section-card">
            <h2>Βαθμολόγηση</h2>
            <p class="text-muted">Η υποβολή δεν βρέθηκε ή δεν έχεις πρόσβαση.</p>
            <a class="btn" href="prof_submissions.php">Επιστροφή στις υποβολές</a>
          </div>
        </main>';
  include __DIR__ . "/../includes/footer.php";
  exit;
}

// Επεξεργασία φόρμας βαθμολόγησης
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $grade_value = trim($_POST["grade_value"] ?? "");

  if ($grade_value === "" || !is_numeric($grade_value)) {
    $error = "Βάλε αριθμητικό βαθμό.";
  } else {
    $grade_num = (float)$grade_value;
    if ($grade_num < 0 || $grade_num > 100) {
      $error = "Ο βαθμός πρέπει να είναι 0–100.";
    } else {
    // Εισαγωγή ή ενημέρωση βαθμού
    $stmt = $conn->prepare("
        INSERT INTO grades (submission_id, professor_id, grade_value)
        VALUES (?,?,?)
        ON DUPLICATE KEY UPDATE
          professor_id = VALUES(professor_id),
          grade_value = VALUES(grade_value),
          graded_at = CURRENT_TIMESTAMP
      ");
      $stmt->bind_param("iid", $submission_id, $professor_id, $grade_num);

      if ($stmt->execute()) {
        $success = "Η βαθμολόγηση αποθηκεύτηκε.";
        $data["grade_value"] = $grade_num;
      } else {
        $error = "Αποτυχία αποθήκευσης βαθμού.";
      }
      $stmt->close();
    }
  }
}

$page_title = "Βαθμολόγηση";
include __DIR__ . "/../includes/header.php";
?>

<main class="dashboard-main">

  <div class="section-card">
    <h2>Βαθμολόγηση</h2>

    <p class="text-muted">
      Φοιτητής: <strong><?= htmlspecialchars($data["student_name"]) ?></strong><br>
      Μάθημα: <strong><?= htmlspecialchars($data["course_code"] . " - " . $data["course_title"]) ?></strong><br>
      Εργασία: <strong><?= htmlspecialchars($data["assignment_title"]) ?></strong><br>
      Αρχείο: <strong><?= htmlspecialchars($data["original_filename"]) ?></strong>
    </p>

    <?php if (!empty($data["submission_text"])): ?>
      <div style="margin: 10px 0;">
        <div class="text-muted"><strong>Σχόλιο φοιτητή:</strong></div>
        <div><?= nl2br(htmlspecialchars($data["submission_text"])) ?></div>
      </div>
    <?php endif; ?>

    <p>
      <a class="btn" href="../pages/download_submission.php?id=<?= (int)$submission_id ?>">Λήψη αρχείου</a>
      <a class="btn gray" style="margin-left:8px;" href="prof_submissions.php">Επιστροφή</a>
    </p>

    <?php if ($error): ?>
      <p style="color:#b00020;"><strong><?= htmlspecialchars($error) ?></strong></p>
    <?php endif; ?>
    <?php if ($success): ?>
      <p style="color:#1f7a3a;"><strong><?= htmlspecialchars($success) ?></strong></p>
    <?php endif; ?>

    <form method="post" style="max-width:520px;">
      <input type="hidden" name="submission_id" value="<?= (int)$submission_id ?>">

      <label>Βαθμός (0–100)</label>
      <input name="grade_value" type="number" step="0.01" min="0" max="100"
             value="<?= htmlspecialchars((string)($data["grade_value"] ?? "")) ?>" required>

      <div style="margin-top:10px;">
        <button class="btn secondary" type="submit">Αποθήκευση</button>
      </div>
    </form>
  </div>

</main>

<?php include __DIR__ . "/../includes/footer.php"; ?>
