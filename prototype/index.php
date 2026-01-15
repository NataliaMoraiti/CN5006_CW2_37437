<?php
// Αρχική Σελίδα

require_once __DIR__ . "/includes/config.php";
$page_title = "UEL - Αρχική";
$active = "home";
include __DIR__ . "/includes/header.php";
?>

<section class="hero-banner" style="background-image:url('assets/images/docklands-campus-accommodation-hero-hp-1920-x-1080.jpg.webp');">
  <div class="hero-overlay">
    <h1>University of East London</h1>
    <p>
     <b>Με έμφαση στην ποιότητα της εκπαίδευσης και την καινοτόμο σκέψη,
     το πανεπιστήμιο μας προσφέρει ένα υποστηρικτικό και σύγχρονο ακαδημαϊκό περιβάλλον
     για όλους.</b>
    </p>
  </div>
</section>

<section class="statbar">
  <div class="stat">
    <div class="stat-num">Τοπ 40 στο Ηνωμένο Βασίλειο</div>
  </div>
  <div class="stat">
    <div class="stat-num">Τοπ 10 στο Ηνωμένο Βασίλειο για θετικότητα</div>
  </div>
  <div class="stat">
    <div class="stat-num">Το ταχύτερα αναπτυσσόμενο πανεπιστήμιο στην Αγγλία</div>
  </div>
</section>

<section class="card">
  <h2 class="section-title">ΠΡΟΓΡΑΜΜΑΤΑ ΣΠΟΥΔΩΝ</h2>

  <div class="quick-grid">
    <a class="quick-card" href="">
      <h3>Bachelors</h3>
      <p>Προπτυχιακά προγράμματα.</p>
    </a>

    <a class="quick-card" href="">
      <h3>Masters</h3>
      <p>Μεταπτυχιακά προγράμματα.</p>
    </a>

    <a class="quick-card" href="">
      <h3>Doctorate</h3>
      <p>Διδακτορικά προγράμματα.</p>
    </a>
  </div>
</section>

<section class="two-col">
  <div class="card">
    <h2 class="section-title">Νέα & Ανακοινώσεις</h2>

    <div class="news-item">
      <h4>Έναρξη εξαμήνου</h4>
      <p class="muted">Οι εγγραφές είναι ανοιχτές μέχρι 14 Ιανουαρίου 2026.</p>
    </div>

    <div class="news-item">
      <h4>Επαγγελματική Σταδιοδρομία</h4>
      <p class="muted">Οι Σύμβουλοι Καριέρας μπορούν να σας βοηθήσουν με την επαγγελματική σας σταδιοδρομία.</p>
    </div>

    <div class="news-item">
      <h4>Φοιτητική Ζωή</h4>
      <p class="muted">Η φοιτητική ζωή στο πανεπιστήμιο περιλαμβάνει ενεργές κοινωνικές δραστηριότητες και υποστήριξη.</p>
    </div>
  </div>

  <div class="card">
    <h2 class="section-title">Δημοφιλείς Ενότητες</h2>

    <div class="feature-list">
      <div class="feature">
        <strong>Σπουδές</strong>
        <div class="muted">Προπτυχικά προγράμματα, μεταπτυχιακά, διδακτορικά.</div>
      </div>
      <div class="feature">
        <strong>Καθηγητές</strong>
        <div class="muted">Γνωρίστε το έμπειρο προσωπικό μας.</div>
      </div>
      <div class="feature">
        <strong>Campus</strong>
        <div class="muted">Γνωρίστε το πανεπιστημιο μας, τις εγκαταστάσεις και τον χώρο.</div>
      </div>
      <div class="feature">
        <strong>Συνεργάτες</strong>
        <div class="muted">Συνεργαζόμενες εταιρείες και οργανισμοί.</div>
      </div>
      <div class="feature">
        <strong>Επικοινωνία</strong>
        <div class="muted">Επικοινωνήστε μαζί μας για περισσότερες πληροφορίες.</div>
      </div>


    </div>
  </div>
</section>

<section class="card">
  <h2 class="section-title">Docklands Campus</h2>
  <p class="muted">Βρείτε μας στην παρακάτω τοποθεσία.</p>
  <div id="map" class="map"></div>
</section>

<!-- Leaflet JS για τον Χάρτη -->  
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="assets/js/map.js"></script>

<?php include __DIR__ . "/includes/footer.php"; ?>
