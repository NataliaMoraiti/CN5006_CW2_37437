<?php
// Περιεχόμενο dashboard για Καθηγητή

require_once __DIR__ . "/../includes/auth.php";

// Έλεγχος ρόλου χρήστη
require_role("professor");

?>

<section>
  <div class="dashboard-grid">

    <a class="dashboard-tile" onclick="location.href='../professor/prof_courses.php'">
      <h3>Δημιουργία και Διαχείριση Μαθημάτων</h3>
      <p>Προσθήκη/επεξεργασία μαθημάτων, περιγραφών και στοιχείων.</p>
    </a>

    <a class="dashboard-tile" onclick="location.href='../professor/prof_assignment_create.php'">
      <h3>Ανάρτηση Εργασιών</h3>
      <p>Σημειώσεις, παρουσιάσεις και βοηθητικό υλικό.</p>
    </a>

    <a class="dashboard-tile" onclick="location.href='../professor/prof_submissions.php'">
      <h3>Προβολή Υποβολών Φοιτητών</h3>
      <p>Προβολή εργασιών και projects φοιτητών.</p>
    </a>

    <a class="dashboard-tile" onclick="location.href='../professor/prof_grade.php'">
      <h3>Καταχώρηση Βαθμών</h3>
      <p>Καταχώρηση και ενημέρωση βαθμολογιών ανά μάθημα.</p>
    </a>

 
   
  </div>
</section>
