<?php
// register.php για εγγραφή χρήστη και εισαγωγή στη βάση δεδομένων με redirect στη σελιδα login


require_once __DIR__ . "/../includes/config.php";

$page_title = "UEL - Εγγραφή";
$active = "register";

$error = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST["full_name"] ?? "");
  $email     = trim($_POST["email"] ?? "");
  $password  = $_POST["password"] ?? "";
  $role      = $_POST["role"] ?? "";
  $code      = trim($_POST["code"] ?? "");

  if ($full_name === "" || $email === "" || $password === "" || $role === "" || $code === "") {
    $error = "Συμπλήρωσε όλα τα πεδία.";
  }

  elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Μη έγκυρο email.";
  }

  elseif (!in_array($role, ["student", "professor"], true)) {
    $error = "Μη έγκυρος ρόλος.";
  }

  else {
    // Έλεγχος ειδικού κωδικού ανά ρόλο
    $expected_code = ($role === "student") ? STUDENT_CODE : PROFESSOR_CODE;

    if ($code !== $expected_code) {
      $error = "Λάθος ειδικός κωδικός εγγραφής για τον επιλεγμένο ρόλο.";
    } else {

      // Έλεγχος αν υπάρχει ήδη το email
      $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
      $stmt->bind_param("s", $email);
      $stmt->execute();
      $result = $stmt->get_result();

      if ($result->num_rows > 0) {
        $error = "Το email χρησιμοποιείται ήδη.";
      } else {
        
        // Δημιουργία hash κωδικού
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Εισαγωγή χρήστη
        $stmt = $conn->prepare(
          "INSERT INTO users (full_name, email, password, role) VALUES (?,?,?,?)"
        );
        $stmt->bind_param("ssss", $full_name, $email, $hashed_password, $role);
        $stmt->execute();

        // Redirect στο login με μήνυμα επιτυχίας
        header("Location: login.php?registered=1");
        exit;
      }
    }
  }
}

include __DIR__ . "/../includes/header.php";

?>


<section class="card">
<h1>Εγγραφή Χρήστη</h1>

<?php if ($error !== ""): ?>
  <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<form method="post" action="register.php">
  <label>Ονοματεπώνυμο:</label><br>
  <input type="text" name="full_name" required><br><br>

  <label>Email:</label><br>
  <input type="email" name="email" required><br><br>

  <label>Password:</label><br>
  <input type="password" name="password" required><br><br>

  <label>Ιδιότητα:</label><br>
  <select name="role" required>
    <option value="student">Φοιτητής</option>
    <option value="professor">Καθηγητής</option>
  </select><br><br>

  <label>Ειδικός κωδικός εγγραφής:</label><br>
  <input type="text" name="code" required><br><br>

  <button class="btn-primary" type="submit">Εγγραφή</button>
</form>

<p style="color: blue;"><a href="login.php">Έχω ήδη λογαριασμό.</a></p>

</section>

<?php
include __DIR__ . "/../includes/footer.php";
?>

