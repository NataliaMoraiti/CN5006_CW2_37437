<?php
// prof_courses.php Σελίδα για διαχείριση μαθημάτων από καθηγητές

require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . "/../includes/auth.php";

require_role("professor");

$professor_id = (int)$_SESSION["user_id"];
$error = "";
$success = "";

// CREATE course
if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["action"] ?? "") === "create") {
  $title = trim($_POST["title"] ?? "");
  $code  = trim($_POST["course_code"] ?? "");
  $desc  = trim($_POST["description"] ?? "");

  if ($title === "" || $code === "") {
    $error = "Συμπλήρωσε τίτλο και κωδικό μαθήματος.";
  } else {
    $stmt = $conn->prepare("INSERT INTO courses (title, course_code, description, professor_id) VALUES (?,?,?,?)");
    $stmt->bind_param("sssi", $title, $code, $desc, $professor_id);
    if ($stmt->execute()) {
      $success = "Το μάθημα δημιουργήθηκε.";
    } else {
      $error = "Αποτυχία δημιουργίας (ίσως υπάρχει ήδη ίδιο course_code).";
    }
    $stmt->close();
  }
}

// DELETE course
if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["action"] ?? "") === "delete") {
  $course_id = (int)($_POST["course_id"] ?? 0);

  $stmt = $conn->prepare("DELETE FROM courses WHERE id = ? AND professor_id = ?");
  $stmt->bind_param("ii", $course_id, $professor_id);
  if ($stmt->execute()) {
    $success = "Το μάθημα διαγράφηκε.";
  } else {
    $error = "Αποτυχία διαγραφής.";
  }
  $stmt->close();
}

// LIST courses του καθηγητή
$stmt = $conn->prepare("SELECT id, title, course_code, created_at FROM courses WHERE professor_id=? ORDER BY created_at DESC");
$stmt->bind_param("i", $professor_id);
$stmt->execute();
$courses = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$page_title = "Διαχείριση Μαθημάτων";
include __DIR__ . "/../includes/header.php";
?>

<main class="dashboard-main">
  <div class="section-card">
    <h2>Διαχείριση Μαθημάτων</h2>

    <?php if ($error): ?>
      <p style="color:#b00020;"><strong><?= htmlspecialchars($error) ?></strong></p>
    <?php endif; ?>
    <?php if ($success): ?>
      <p style="color:#1f7a3a;"><strong><?= htmlspecialchars($success) ?></strong></p>
    <?php endif; ?>

    <h3>+ Νέο Μάθημα</h3>
    <form method="post">
      <input type="hidden" name="action" value="create">
      <div style="display:grid; gap:10px; max-width:520px;">
        <input name="title" placeholder="Τίτλος μαθήματος" required>
        <input name="course_code" placeholder="Κωδικός (π.χ. WD101)" required>
        <textarea name="description" placeholder="Περιγραφή (προαιρετικό)"></textarea>
        <button class="btn secondary" type="submit">Δημιουργία</button>
      </div>
    </form>
  </div>

  <div class="section-card">
    <h3>Τα Μαθήματά Μου</h3>

    <?php if (empty($courses)): ?>
      <p class="text-muted">Δεν υπάρχουν μαθήματα ακόμη.</p>
    <?php else: ?>
      <?php foreach ($courses as $c): ?>
        <div class="item-row">
          <div>
            <strong><?= htmlspecialchars($c["title"]) ?></strong>
            <div class="text-muted"><?= htmlspecialchars($c["course_code"]) ?></div>
          </div>

          <form method="post" onsubmit="return confirm('Να διαγραφεί το μάθημα;');" style="margin:0;">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="course_id" value="<?= (int)$c["id"] ?>">
            <button class="btn gray" type="submit">Διαγραφή</button>
          </form>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</main>

<?php include __DIR__ . "/../includes/footer.php"; ?>
