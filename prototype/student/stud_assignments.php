<?php
// stud_assignments.php Σελίδα για εμφάνιση εργασιών φοιτητών 

require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . "/../includes/auth.php";


require_role("student");

$student_id = (int)$_SESSION["user_id"];

// Assignments για τα courses που είναι enrolled ο φοιτητής
$stmt = $conn->prepare("
  SELECT a.id AS assignment_id, a.title AS assignment_title, a.description, a.due_at,
         c.id AS course_id, c.title AS course_title, c.course_code,
         s.id AS submission_id, s.submitted_at
  FROM enrollments e
  JOIN courses c ON c.id = e.course_id
  JOIN assignments a ON a.course_id = c.id
  LEFT JOIN submissions s
    ON s.assignment_id = a.id AND s.student_id = e.student_id
  WHERE e.student_id = ?
  ORDER BY a.created_at DESC
");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$page_title = "Εργασίες Μου";
include __DIR__ . "/../includes/header.php";
?>

<main class="dashboard-main">

  <div class="section-card">
    <h2>Εργασίες Μου</h2>
    <p class="text-muted">Εδώ εμφανίζονται οι εργασίες από τα μαθήματα στα οποία είσαι εγγεγραμμένος/η.</p>
  </div>

  <div class="section-card">
    <?php if (empty($rows)): ?>
      <p class="text-muted">Δεν υπάρχουν εργασίες αυτή τη στιγμή.</p>
    <?php else: ?>
      <?php foreach ($rows as $r): ?>
        <div class="item-row">
          <div>
            <strong><?= htmlspecialchars($r["assignment_title"]) ?></strong>
            <div class="text-muted">
              <?= htmlspecialchars($r["course_code"] . " - " . $r["course_title"]) ?>
              <?php if (!empty($r["due_at"])): ?>
                • Due: <?= htmlspecialchars($r["due_at"]) ?>
              <?php endif; ?>
              <?php if (!empty($r["submitted_at"])): ?>
                • Υποβλήθηκε: <?= htmlspecialchars($r["submitted_at"]) ?>
              <?php endif; ?>
            </div>
          </div>

          <?php if (empty($r["submission_id"])): ?>
            <a class="btn secondary" href="stud_submit.php?assignment_id=<?= (int)$r["assignment_id"] ?>">
              Υποβολή
            </a>
          <?php else: ?>
            <span class="btn gray" style="cursor:default;">Υποβλήθηκε</span>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

</main>

<?php include __DIR__ . "/../includes/footer.php"; ?>
