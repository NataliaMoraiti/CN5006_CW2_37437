<?php
// stud_grades.php Σελίδα για εμφάνιση βαθμών φοιτητών

require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . "/../includes/auth.php";

require_role("student");

$student_id = (int)$_SESSION["user_id"];

// Φέρνουμε assignments από enrolled courses, υποβολές και βαθμούς
$stmt = $conn->prepare("
  SELECT
    c.course_code,
    c.title AS course_title,
    a.title AS assignment_title,
    a.due_at,
    s.submitted_at,
    g.grade_value,
    g.graded_at
  FROM enrollments e
  JOIN courses c ON c.id = e.course_id
  JOIN assignments a ON a.course_id = c.id
  LEFT JOIN submissions s
    ON s.assignment_id = a.id AND s.student_id = e.student_id
  LEFT JOIN grades g
    ON g.submission_id = s.id
  WHERE e.student_id = ?
  ORDER BY c.course_code ASC, a.created_at DESC
");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$page_title = "Οι Βαθμοί Μου";
include __DIR__ . "/../includes/header.php";
?>

<main class="dashboard-main">

  <div class="section-card">
    <h2>Οι Βαθμοί Μου</h2>
    <p class="text-muted">
      Εδώ βλέπεις τις εργασίες και την κατάσταση βαθμολόγησης.
      Αν δεν έχεις υποβάλει κάτι, θα φαίνεται ως “Δεν υποβλήθηκε”.
    </p>
  </div>

  <div class="section-card">
    <?php if (empty($rows)): ?>
      <p class="text-muted">Δεν υπάρχουν διαθέσιμα μαθήματα/εργασίες.</p>
    <?php else: ?>
      <?php foreach ($rows as $r): ?>
        <div class="item-row" style="align-items:flex-start;">
          <div style="min-width:0;">
            <strong><?= htmlspecialchars($r["course_code"] . " - " . $r["course_title"]) ?></strong>
            <div class="text-muted">
              Εργασία: <?= htmlspecialchars($r["assignment_title"]) ?>
              <?php if (!empty($r["due_at"])): ?>
                • Due: <?= htmlspecialchars($r["due_at"]) ?>
              <?php endif; ?>
            </div>

            <div style="margin-top:6px;">
              <?php if (empty($r["submitted_at"])): ?>
                <div class="text-muted">Κατάσταση: <strong>Δεν υποβλήθηκε</strong></div>
              <?php else: ?>
                <div class="text-muted">Υποβλήθηκε: <?= htmlspecialchars($r["submitted_at"]) ?></div>

                <?php if ($r["grade_value"] === null): ?>
                  <div class="text-muted">Βαθμός: <strong>Σε αναμονή</strong></div>
                <?php else: ?>
                  <div>Βαθμός: <strong><?= htmlspecialchars($r["grade_value"]) ?>/100</strong></div>
                  <?php if (!empty($r["graded_at"])): ?>
                    <div class="text-muted">Βαθμολογήθηκε: <?= htmlspecialchars($r["graded_at"]) ?></div>
                  <?php endif; ?>

                <?php endif; ?>
              <?php endif; ?>
            </div>
          </div>

          <div style="flex-shrink:0;">
            <?php if (empty($r["submitted_at"])): ?>
              <span class="btn gray" style="cursor:default;">—</span>
            <?php else: ?>
              <a class="btn" href="stud_assignments.php">Εργασίες</a>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

</main>

<?php include __DIR__ . "/../includes/footer.php"; ?>
