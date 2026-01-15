<?php
// dashboard.php όπου ελέγχει το login και φορτώνει περιεχόμενο ανά ρόλο
require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . "/../includes/auth.php";
$page_title = "UEL - Dashboard";
$active = "dashboard";


require_login();

$role = $_SESSION["role"] ?? "";

include __DIR__ . "/../includes/header.php";

?>

<section>
<h1>Dashboard</h1>
<p>
  Γεια σου, <strong><?php echo htmlspecialchars($_SESSION["full_name"] ?? ""); ?></strong>!
</p>
</section>

<?php

// Φορτώνει διαφορετικό dashboard ανά ρόλο
if ($role === "student") {
  include __DIR__ . "/../student/student_dashboard.php";
} elseif ($role === "professor") {
  include __DIR__ . "/../professor/professor_dashboard.php";
} else {
  echo "<p style='color:red;'>Άγνωστος ρόλος.</p>";
}
?>


<?php
include __DIR__ . "/../includes/footer.php";
?>
