<!-- Header των σελιδών -->

<!doctype html>
<html lang="el">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo htmlspecialchars($page_title ?? "UEL - Πανεπιστήμιο"); ?></title>

  <link rel="stylesheet" href="/ProjectsMC/ind_ass_37437/prototype/assets/css/style.css">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

</head>
<body>

<header class="topbar">
  <div class="container topbar-inner">
    <div class="logo">
        <img src="/ProjectsMC/ind_ass_37437/prototype/assets/images/uel-logo-black.png"
          alt="Λογότυπο University of East London">
        <span>University of East London</span>
    </div>

    <!-- Μενου πλοήγησης -->
    <nav class="nav">
      <a class="<?= ($active ?? '') === 'home' ? 'active' : '' ?>" href="/ProjectsMC/ind_ass_37437/prototype/index.php">Αρχική</a>

      <?php if (!empty($_SESSION["user_id"])): ?>
        <a class="<?= ($active ?? '') === 'dashboard' ? 'active' : '' ?>" href="/ProjectsMC/ind_ass_37437/prototype/pages/dashboard.php">Dashboard</a>
        <a href="/ProjectsMC/ind_ass_37437/prototype/pages/logout.php">Αποσύνδεση</a>
      <?php else: ?>
        <a class="<?= ($active ?? '') === 'login' ? 'active' : '' ?>" href="/ProjectsMC/ind_ass_37437/prototype/pages/login.php">Σύνδεση</a>
        <a class="<?= ($active ?? '') === 'register' ? 'active' : '' ?>" href="/ProjectsMC/ind_ass_37437/prototype/pages/register.php">Εγγραφή</a>
      <?php endif; ?>
    </nav>
  </div>
</header>

<main class="container">
