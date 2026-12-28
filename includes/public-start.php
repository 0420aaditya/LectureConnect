<?php
/** Opens public pages (home, about, features, how it works, contact). Set $pageTitle and optionally $activePage. */
$layout = 'public';
include INC . 'head.php';
$links = ['home' => ['Home', 'index.php'], 'about' => ['About', 'about.php'], 'features' => ['Features', 'features.php'], 'how' => ['How it works', 'how-it-works.php'], 'contact' => ['Contact', 'contact.php']];
?>
<body class="public">
<a class="skip-link" href="#main-content">Skip to main content</a>
<header class="public-header">
  <nav class="navbar navbar-expand-lg container" aria-label="Main navigation">
    <a class="navbar-brand" href="<?= url('index.php') ?>"><img src="<?= asset('icons/favicon.svg') ?>" width="34" height="34" alt=""> <?= APP_NAME ?></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNav" aria-controls="publicNav" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="publicNav">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
        <?php foreach ($links as $key => [$label, $file]): ?>
          <li class="nav-item"><a class="nav-link<?= ($activePage ?? '') === $key ? ' active' : '' ?>" href="<?= url($file) ?>"<?= ($activePage ?? '') === $key ? ' aria-current="page"' : '' ?>><?= e($label) ?></a></li>
        <?php endforeach; ?>
        <li class="nav-item ms-lg-2"><a class="btn btn-outline-primary" href="<?= url('login.php') ?>">Log in</a></li>
        <li class="nav-item"><a class="btn btn-primary" href="<?= url('register.php') ?>">Student registration</a></li>
      </ul>
    </div>
  </nav>
</header>
<main id="main-content" tabindex="-1">
