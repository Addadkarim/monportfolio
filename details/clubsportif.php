<?php
$pageTitle = 'Gestion Club Sportif - Détails';
require '../includes/header.php';
?>

  <div class="detail-projet">
    <a href="index.php#projets" class="btn-retour">← Retour aux projets</a>

    <p class="section-tag">// PROJET ÉCOLE · GESTION D'UN CLUB SPORTIF</p>
    <h2>PROJET — GESTION D'UN CLUB SPORTIF</h2>

    <img src="assets/projets/clubsport.jpg" alt="Capture du projet Club Sportif" class="detail-img">

    <div class="detail-bloc">
      <h3>RÉCAPITULATIF — PROJET GESTION D'UN CLUB SPORTIF</h3>
      Développement d'une application web de gestion (Club de sport) : Conception d'une solution complète basée sur l'architecture MVC. Implémentation du système d'authentification (inscription/connexion sécurisée) et d'un tableau de bord pour la gestion dynamique des membres (CRUD).
    </div>

    <div class="detail-bloc">
      <h4>Notions travaillées</h4>
      <p><strong>Contexte</strong></p>
      <p>Développement d'une application d'administration logicielle destinée à la gestion interne d'un club de sport. L'objectif est de centraliser les informations des adhérents, des entraîneurs et des activités sportives de la structure.</p>
      <p><strong>Outils utilisés</strong></p>
      <p>PHP, MySQL pour la gestion de la base de données, structuration selon le modèle MVC (Modèle-Vue-Contrôleur) avec création de scripts SQL dédiés.</p>
      <p><strong>Conclusion</strong></p>
      <p>Le système intègre des interfaces sécurisées permettant d'exécuter des opérations CRUD (Création, Lecture, Mise à jour, Suppression) sur l'ensemble de l'organisation, offrant ainsi un gain de temps considérable pour l'administration du club.</p>
    </div>

    <div class="projet-btns">
      <a href="/Promo321/info/cours_info_shapeche/projet__30_01/index.php" class="btn-voir" target="_blank">Voir le projet</a>
      <a href="<?= $githubRepos['clubsportif'] ?>" class="btn-code" target="_blank">Voir le code</a>
    </div>
  </div>

<?php require '../includes/footer.php'; ?>
