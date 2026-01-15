<?php
//Σελίδα Login.php 

require_once __DIR__ . "/../includes/config.php";
$page_title = "UEL - Σύνδεση";
$active = "login";

$error = "";

// Όταν συμπληρωθεί η φόρμα:
if ($_SERVER["REQUEST_METHOD"] === "POST") {

  $email = trim($_POST["email"] ?? "");
  $password = $_POST["password"] ?? "";

  if ($email === "" || $password === "") {
    $error = "Συμπλήρωσε email και password.";
  } else {

    $stmt = $conn->prepare(
      "SELECT id, full_name, email, password, role FROM users WHERE email = ?"
    );
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();


    // Έλεγχος κωδικού
    if (!$user || !password_verify($password, $user["password"])) {
      $error = "Λάθος email ή password.";
    } else {

      session_regenerate_id(true);
      
      // Αποθήκευση στοιχείων χρήστη στο session
      $_SESSION["user_id"] = $user["id"];
      $_SESSION["full_name"] = $user["full_name"];
      $_SESSION["role"] = $user["role"];

      header("Location: dashboard.php");
      exit;
    }
  }
}

include __DIR__ . "/../includes/header.php";

?>


<section class="card">
<h1>Σύνδεση</h1>

<?php if (!empty($_GET["registered"])): ?>
  <p style="color:green;">Η εγγραφή ολοκληρώθηκε επιτυχώς.</p>
<?php endif; ?>

<?php if ($error !== ""): ?>
  <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<form method="post" action="login.php">
  <label>Email:</label><br>
  <input type="email" name="email" required><br><br>

  <label>Password:</label><br>
  <input type="password" name="password" required><br><br>

  <button class="btn-primary" type="submit">Σύνδεση</button>
</form>
</section>

<?php
include __DIR__ . "/../includes/footer.php";
?>
