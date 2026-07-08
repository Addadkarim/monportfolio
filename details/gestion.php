<?php
$pageTitle = 'Gestion finance - Détails';
require '../includes/header.php';
?>

  <div class="detail-projet">
    <a href="index.php#projets" class="btn-retour">← Retour aux projets</a>

    <p class="section-tag">// PROJET ÉCOLE · Projet 04_12</p>
    <h2>Gestion finance</h2>

    <img src="assets/projets/gestion.png" alt="Capture du projet Gestion finance" class="detail-img">

    <div class="detail-bloc">
      <h3>RÉCAPITULATIF – Projet Gestion finance (Projet 04_12)</h3>
      Développement d'une application de gestion financière personnelle : Conception de l'architecture de la base de données pour assurer le suivi et la persistance des transactions. Modélisation et développement d'un back-office complet permettant l'administration des données via des opérations CRUD sécurisées.
    </div>

    <div class="detail-bloc">
      <h4>Notions travaillées</h4>
      <p><strong>Contexte</strong></p>
      <p>Création d'une application web nommée Fin du mois permettant de gérer son budget personnel. Le projet vise à centraliser les flux financiers en séparant les rentrées d'argent (salaires), les dépenses (avec catégorisation) et l'épargne mensuelle.</p>
      <p><strong>Outils utilisés</strong></p>
      <p>PHP avec l'extension PDO pour la connexion MySQL, HTML5, et le framework Bootstrap 5 pour concevoir une interface utilisateur claire et réactive.</p>
      <p><strong>Conclusion</strong></p>
      <p>Ce projet m'a permis de consolider mes acquis sur la manipulation de bases de données relationnelles (opérations CRUD) et la réalisation de requêtes SQL calculées (comme l'affichage de la somme totale des revenus).</p>
    </div>

    <div class="projet-btns">
      <a href="/Promo321/info/cours_info_shapeche/projet__30_01/index.php" class="btn-voir" target="_blank">Voir le projet</a>
      <a href="<?= $githubRepos['gestion'] ?>" class="btn-code" target="_blank">Voir le code</a>
    </div>
  </div>

<?php require '../includes/footer.php'; ?>
