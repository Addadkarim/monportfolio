<?php
$pageTitle = 'Snowglide - Détails';
require '../includes/header.php';
?>

  <div class="detail-projet">
    <a href="index.php#projets" class="btn-retour">← Retour aux projets</a>

    <p class="section-tag">// PROJET ÉCOLE · Site Vitrine</p>
    <h2>Snowglide</h2>

    <img src="assets/projets/chrome.png" alt="Capture du projet Snowglide" class="detail-img">

    <div class="detail-bloc">
      <h2>RÉCAPITULATIF – Projet SNOWGLIDE </h2>
      <h4>SNow Glide est une extension Chrome ajoutant quelques fonctionnalités aux formulaires de création de tickets incident sur Service Now : remplissage automatique du title, remplissage automatique du ticket pour les sujets redondants</h4>
    </div>

    <div class="detail-bloc">
      <h4>Notions travaillées</h4>
      <p><strong>Contexte</strong></p>
      <ul>
        SNow Glide est un projet personnel réalisé pour améliorer la réalisations des tâches répétitives des techniciens Service Desk (voir expérience professionnelle). Développée en solo, l'objectif était de concevoir et déployer une extension chrome non répertoriée.
      </ul>
      <p><strong>Expression des besoins</strong></p>
      <ul>
        L'extension répond aux besoins de trois types d'utilisateurs distincts :<br>
        <h4>Besoins fonctionnels</h4>
        <li> Faire apparaître la catégorisation du ticket dans son title en respectant un format précis pour plus de clarté</li>
        <li>Remplissage rapide de tickets sur les sujets récurrents habituels (compte windows bloqué, mot de passe expiré, problèmes de connexion...)</li>
        <h4>Besoins non fonctionnels</h4>
        <li>Liste déroulante des templates intégrée directement à l'interface traditionnelle de Service Now</li>
        <li>Interface responsive avec Bootstrap</li>
        <li>Versioning avec Git / GitHub</li>
        </li>
      </ul>
    </div>


    <div class="projet-btns">
      <a href="/Promo321/info/cours_info_shapeche/projet__30_01/index.php" class="btn-voir" target="_blank">Voir le projet</a>
      <a href="<?= $githubRepos['snowglide'] ?>" class="btn-code" target="_blank">Voir le code</a>
    </div>
  </div>

<?php require '../includes/footer.php'; ?>
