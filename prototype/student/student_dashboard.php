<?php
//Περιεχόμενο dashboard για Φοιτητή

require_once __DIR__ . "/../includes/auth.php";

// Έλεγχος ρόλου χρήστη
require_role("student");
?>

<section>
  <div class="dashboard-grid">

    <div class="dashboard-tile" onclick="location.href='../student/stud_courses.php'">
      <h3>Μαθήματα</h3>
      <p>Προβολή μαθημάτων και διδακτικής ύλης.</p>
    </div>

    <div class="dashboard-tile" onclick="location.href='../student/stud_assignments.php'">
      <h3>Εργασίες</h3>
      <p>Προβολή και υποβολή εργασιών εξαμήνου.</p>
    </div>

    <div class="dashboard-tile" onclick="location.href='../student/stud_grades.php'">
      <h3>Βαθμολογίες</h3>
      <p>Προβολή βαθμών και προόδου.</p>
    </div>

  </div>
</section>

<br>