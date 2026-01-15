<?php
// auth.php για έλεγχο σύνδεσης και ρόλων

// Επαληθεύουμε ότι υπάρχει session
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}


function require_login() {
    if (empty($_SESSION["user_id"])) {
    header("Location: ../pages/login.php");
    exit;
  }
}

function forbidden_action($details = "") {
  http_response_code(403);
  echo "<h1>Forbidden Action</h1>";
  if ($details !== "") {
    echo "<p>" . htmlspecialchars($details) . "</p>";
  }
  exit;
}


function require_role($role) {
  require_login();
  if (($_SESSION["role"] ?? "") !== $role) {
    forbidden_action("Δεν έχετε δικαίωμα πρόσβασης σε αυτή τη σελίδα.");

  }
}

