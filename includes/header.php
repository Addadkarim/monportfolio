<?php
require __DIR__ . '/config.php';
$pageTitle = $pageTitle ?? 'Karim ADDAD - Portfolio';
?>
<!DOCTYPE html>
<html lang="fr" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <base href="<?= htmlspecialchars($base) ?>">
  <link rel="stylesheet" href="style.css?v=13">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

<div class="bg-anim" aria-hidden="true">
  <span class="blob b1"></span>
  <span class="blob b2"></span>
  <span class="blob b3"></span>
</div>

<header class="nav">
  <a href="index.php#accueil" class="nav-logo">Karim<span>.</span></a>
  <nav class="nav-links" id="navLinks">
    <a href="index.php#accueil">Accueil</a>
    <a href="index.php#apropos">À propos</a>
    <a href="index.php#competences">Compétences</a>
    <a href="index.php#entreprise">Entreprise</a>
    <a href="index.php#projets">Projets</a>
    <a href="index.php#veille">Veille</a>
    <a href="index.php#contact">Contact</a>
  </nav>
  <div class="nav-right">
    <button type="button" class="theme-btn" id="themeBtn" aria-label="Changer le thème">
      <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
      <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
    </button>
    <button type="button" class="nav-toggle" id="navToggle" aria-label="Menu">☰</button>
  </div>
</header>

<main class="main">
