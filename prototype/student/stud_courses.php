<?php
// stud_courses.php Σελίδα για εμφάνιση μαθημάτων φοιτητών

require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . "/../includes/auth.php";

require_role("student");

$student_id = (int)$_SESSION["user_id"];

// Φέρνουμε τα μαθήματα που είναι enrolled ο φοιτητής 
$stmt = $conn->prepare("
  SELECT
    c.id,
    c.course_code,
    c.title,
    c.description,
    c.created_at
  FROM enrollments e
  JOIN courses c ON c.id = e.course_id
  WHERE e.student_id = ?
  ORDER BY c.course_code ASC
");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$courses = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$page_title = "Τα Μαθήματά Μου";
include __DIR__ . "/../includes/header.php";
?>

<main class="dashboard-main">

  <div class="section-card">
    <h2>Τα Μαθήματά Μου</h2>
    <p class="text-muted">Εδώ εμφανίζονται τα μαθήματα στα οποία είσαι εγγεγραμμένος/η.</p>
  </div>

  <div class="section-card">
    <?php if (empty($courses)): ?>
      <p class="text-muted">Δεν υπάρχουν εγγραφές σε μαθήματα.</p>
    <?php else: ?>
      <?php foreach ($courses as $c): ?>
        <div class="item-row" style="align-items:flex-start;">
          <div style="min-width:0;">
            <strong><?= htmlspecialchars($c["course_code"] . " - " . $c["title"]) ?></strong>
            <?php if (!empty($c["description"])): ?>
              <div class="text-muted"><?= nl2br(htmlspecialchars($c["description"])) ?></div>
            <?php endif; ?>
          </div>

          <a class="btn" href="stud_assignments.php">Εργασίες</a>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

</main>

<?php include __DIR__ . "/../includes/footer.php"; ?>
