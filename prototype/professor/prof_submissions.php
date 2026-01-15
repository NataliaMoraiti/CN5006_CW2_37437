<?php
// prof_submissions.php Σελίδα για εμφάνιση υποβολών φοιτητών από καθηγητές

require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . "/../includes/auth.php";

require_role("professor");

$professor_id = (int)$_SESSION["user_id"];

// Φέρνουμε submissions για assignments των courses του καθηγητή
$stmt = $conn->prepare("
  SELECT
    s.id AS submission_id,
    s.submitted_at,
    s.original_filename,
    s.file_path,
    s.submission_text,
    u.full_name AS student_name,
    u.email AS student_email,
    a.id AS assignment_id,
    a.title AS assignment_title,
    c.course_code,
    c.title AS course_title,
    g.grade_value,
    g.graded_at
  FROM submissions s
  JOIN users u ON u.id = s.student_id
  JOIN assignments a ON a.id = s.assignment_id
  JOIN courses c ON c.id = a.course_id
  LEFT JOIN grades g ON g.submission_id = s.id
  WHERE c.professor_id = ?
  ORDER BY s.submitted_at DESC
");
$stmt->bind_param("i", $professor_id);
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$page_title = "Υποβολές Φοιτητών";
include __DIR__ . "/../includes/header.php";
?>

<main class="dashboard-main">
  <div class="section-card">
    <h2>Υποβολές Φοιτητών</h2>
    <p class="text-muted">Εμφανίζονται μόνο υποβολές από μαθήματα που ανήκουν στον λογαριασμό σας.</p>
  </div>

  <div class="section-card">
    <?php if (empty($rows)): ?>
      <p class="text-muted">Δεν υπάρχουν υποβολές ακόμη.</p>
    <?php else: ?>
      <?php foreach ($rows as $r): ?>
        <div class="item-row" style="align-items:flex-start;">
          <div style="min-width: 0;">
            <strong><?= htmlspecialchars($r["student_name"]) ?></strong>
            <div class="text-muted"><?= htmlspecialchars($r["student_email"]) ?></div>

            <div style="margin-top:6px;">
              <div><strong><?= htmlspecialchars($r["course_code"] . " - " . $r["course_title"]) ?></strong></div>
              <div class="text-muted">Εργασία: <?= htmlspecialchars($r["assignment_title"]) ?></div>
              <div class="text-muted">Υποβλήθηκε: <?= htmlspecialchars($r["submitted_at"]) ?></div>
            </div>

            <?php if (!empty($r["submission_text"])): ?>
              <div style="margin-top:8px;">
                <div class="text-muted"><strong>Σχόλιο φοιτητή:</strong></div>
                <div><?= nl2br(htmlspecialchars($r["submission_text"])) ?></div>
              </div>
            <?php endif; ?>

            <?php if ($r["grade_value"] !== null): ?>
              <div style="margin-top:8px;">
                <div><strong>Βαθμός:</strong> <?= htmlspecialchars($r["grade_value"]) ?></div>
                <div class="text-muted">Βαθμολογήθηκε: <?= htmlspecialchars($r["graded_at"]) ?></div>
              </div>
            <?php else: ?>
              <div class="text-muted" style="margin-top:8px;">Δεν έχει βαθμολογηθεί ακόμα.</div>
            <?php endif; ?>
          </div>

          <div style="display:flex; flex-direction:column; gap:8px; flex-shrink:0;">
            <a class="btn" href="../pages/download_submission.php?id=<?= (int)$r["submission_id"] ?>">
              Λήψη αρχείου
            </a>

            <a class="btn secondary" href="prof_grade.php?submission_id=<?= (int)$r["submission_id"] ?>">
              <?= $r["grade_value"] !== null ? "Επεξεργασία" : "Βαθμολόγηση" ?>
            </a>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</main>

<?php include __DIR__ . "/../includes/footer.php"; ?>
