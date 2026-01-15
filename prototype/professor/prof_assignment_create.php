<?php
// prof_assignment_create.php Σελίδα για ανάρτηση και διαχείριση εργασιών από καθηγητές

require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . "/../includes/auth.php";

require_role("professor");

$professor_id = (int)$_SESSION["user_id"];
$error = "";
$success = "";

// LIST μαθήματα του καθηγητή για επιλογή κατά τη δημιουργία εργασίας
$stmt = $conn->prepare("SELECT id, title, course_code FROM courses WHERE professor_id=? ORDER BY created_at DESC");
$stmt->bind_param("i", $professor_id);
$stmt->execute();
$courses = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// CREATE assignment
if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["action"] ?? "") === "create") {
  $course_id = (int)($_POST["course_id"] ?? 0);
  $title = trim($_POST["title"] ?? "");
  $desc  = trim($_POST["description"] ?? "");
  $due   = trim($_POST["due_at"] ?? "");

  if ($course_id <= 0 || $title === "") {
    $error = "Συμπλήρωσε μάθημα και τίτλο εργασίας.";
  } else {

  // Έλεγχος ότι το μάθημα ανήκει στον καθηγητή
    $chk = $conn->prepare("SELECT id FROM courses WHERE id=? AND professor_id=?");
    $chk->bind_param("ii", $course_id, $professor_id);
    $chk->execute();
    $ok = $chk->get_result()->fetch_assoc();
    $chk->close();

    if (!$ok) {
      $error = "Forbidden Action";
    } else {
      $dueSql = null;
      if ($due !== "") {
        $dueSql = str_replace("T", " ", $due) . ":00";
      }

      $stmt = $conn->prepare("INSERT INTO assignments (course_id, title, description, due_at) VALUES (?,?,?,?)");
      $stmt->bind_param("isss", $course_id, $title, $desc, $dueSql);

      if ($stmt->execute()) {
        $success = "Η εργασία αναρτήθηκε.";
      } else {
        $error = "Αποτυχία ανάρτησης εργασίας.";
      }
      $stmt->close();
    }
  }
}

// DELETE assignment
if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["action"] ?? "") === "delete") {
  $assignment_id = (int)($_POST["assignment_id"] ?? 0);

  // Διαγραφή μόνο αν η εργασία ανήκει σε μάθημα του καθηγητή
  $stmt = $conn->prepare("
    DELETE a FROM assignments a
    JOIN courses c ON c.id = a.course_id
    WHERE a.id = ? AND c.professor_id = ?
  ");
  $stmt->bind_param("ii", $assignment_id, $professor_id);

  if ($stmt->execute()) {
    $success = "Η εργασία διαγράφηκε.";
  } else {
    $error = "Αποτυχία διαγραφής εργασίας.";
  }
  $stmt->close();
}

// LIST assignments του καθηγητή
$stmt = $conn->prepare("
  SELECT a.id, a.title, a.due_at, a.created_at,
         c.title AS course_title, c.course_code
  FROM assignments a
  JOIN courses c ON c.id = a.course_id
  WHERE c.professor_id = ?
  ORDER BY a.created_at DESC
");
$stmt->bind_param("i", $professor_id);
$stmt->execute();
$assignments = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$page_title = "Ανάρτηση Εργασιών";
include __DIR__ . "/../includes/header.php";
?>

<main class="dashboard-main">

  <div class="section-card">
    <h2>Ανάρτηση Εργασιών</h2>

    <?php if ($error): ?>
      <p style="color:#b00020;"><strong><?= htmlspecialchars($error) ?></strong></p>
    <?php endif; ?>
    <?php if ($success): ?>
      <p style="color:#1f7a3a;"><strong><?= htmlspecialchars($success) ?></strong></p>
    <?php endif; ?>

    <h3>+ Νέα Εργασία</h3>

    <?php if (empty($courses)): ?>
      <p class="text-muted">Δεν έχεις μαθήματα. Δημιούργησε πρώτα μάθημα.</p>
    <?php else: ?>
      <form method="post">
        <input type="hidden" name="action" value="create">

        <div style="display:grid; gap:10px; max-width:560px;">
          <label>
            Μάθημα
            <select name="course_id" required>
              <option value="">-- επίλεξε --</option>
              <?php foreach ($courses as $c): ?>
                <option value="<?= (int)$c["id"] ?>">
                  <?= htmlspecialchars($c["course_code"] . " - " . $c["title"]) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </label>

          <label>
            Τίτλος εργασίας
            <input name="title" required placeholder="π.χ. Assignment 1">
          </label>

          <label>
            Περιγραφή (προαιρετικό)
            <br>
            <textarea name="description" placeholder="Οδηγίες, απαιτήσεις κλπ"></textarea>
          </label>

          <label>
            Προθεσμία (προαιρετικό)
            <input type="datetime-local" name="due_at">
          </label>

          <button class="btn secondary" type="submit">Ανάρτηση</button>
        </div>
      </form>
    <?php endif; ?>
  </div>

  <div class="section-card">
    <h3>Οι Εργασίες μου</h3>

    <?php if (empty($assignments)): ?>
      <p class="text-muted">Δεν υπάρχουν εργασίες ακόμα.</p>
    <?php else: ?>
      <?php foreach ($assignments as $a): ?>
        <div class="item-row">
          <div>
            <strong><?= htmlspecialchars($a["title"]) ?></strong>
            <div class="text-muted">
              <?= htmlspecialchars($a["course_code"] . " - " . $a["course_title"]) ?>
              <?php if (!empty($a["due_at"])): ?>
                • Due: <?= htmlspecialchars($a["due_at"]) ?>
              <?php endif; ?>
            </div>
          </div>

          <form method="post" onsubmit="return confirm('Να διαγραφεί η εργασία;');" style="margin:0;">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="assignment_id" value="<?= (int)$a["id"] ?>">
            <button class="btn gray" type="submit">Διαγραφή</button>
          </form>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

</main>

<?php include __DIR__ . "/../includes/footer.php"; ?>
