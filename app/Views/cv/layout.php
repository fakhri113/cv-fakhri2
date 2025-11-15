<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= esc($biodata['full_name']) ?> - Curriculum Vitae</title>

  <!-- Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

  <!-- STYLE -->
  <link rel="stylesheet" href="<?= base_url('assets/style.css') ?>">
</head>
<body>

  <!-- Navbar -->
  <?= view('cv/partials/navbar') ?>

  <!-- HERO -->
  <header class="hero">
    <div class="container">
      <h1><?= esc($biodata['full_name']) ?></h1>
    </div>
  </header>

  <!-- MAIN CONTENT -->
  <main class="container main">
    <?php if ($page === 'home'): ?>
      <?= view('cv/pages/home') ?>
    <?php elseif ($page === 'education'): ?>
      <?= view('cv/pages/education') ?>
    <?php elseif ($page === 'experience'): ?>
      <?= view('cv/pages/experience') ?>
    <?php elseif ($page === 'skills'): ?>
      <?= view('cv/pages/skills') ?>
    <?php elseif ($page === 'portfolio'): ?>
      <?= view('cv/pages/portfolio') ?>
    <?php endif; ?>
  </main>

  <!-- Footer -->
  <?= view('cv/partials/footer') ?>

  <!-- SCRIPT -->
  <script src="<?= base_url('js/script.js') ?>"></script>


</body>
</html>


