<?php
$pageTitle = 'Projet WordPress - Détails';
require '../includes/header.php';
?>

  <div class="detail-projet">
    <a href="index.php#projets" class="btn-retour">← Retour aux projets</a>

    <p class="section-tag">// Projet WordPress</p>
    <h2>E-enseignant (WordPress)</h2>

    <img src="assets/projets/wordpress.png" alt="Capture du projet WordPress" class="detail-img">

    <div class="detail-bloc">
      <h3>RÉCAPITULATIF – Projet WordPress</h3>
      Dans le cadre de ce projet pour le CFA, nous avons conçu un site WordPress intégrant une dimension ludique : chaque membre de l'équipe a développé son propre jeu en C. Pour ma part, j'ai codé un Blackjack enrichi d'un système de villes offrant des variations de gameplay, avant d'assurer son intégration fonctionnelle au sein du CMS.
    </div>

    <div class="detail-bloc">
      <h4>Notions travaillées</h4>
      <p><strong>Contexte</strong></p>
      <p>Conception et développement d'un site web complet pour le CFA INSTA dans le cadre d'un projet de groupe collaboratif (réalisé avec Moaad, Karim et Mamadou). Mon rôle principal s'est concentré sur la création et l'intégration de la page de présentation détaillée de l'école.</p>
      <p><strong>Outils utilisés</strong></p>
      <p>Le système de gestion de contenu WordPress pour le développement du site, Figma pour la création des maquettes UI/UX, Trello pour la répartition des tâches en méthode agile, et ClickUp pour le diagramme de Gantt.</p>
      <p><strong>Conclusion</strong></p>
      <p>Ce projet m'a permis de maîtriser l'écosystème WordPress, de comprendre l'importance d'un prototypage soigné avec Figma, et de développer mes compétences en travail d'équipe et en gestion de projet.</p>
    </div>

    <div class="projet-btns">
      <a href="http://e-enseignant.duckdns.org/" class="btn-voir" target="_blank">Voir le projet</a>
      <a href="<?= $githubRepos['wordpress'] ?>" class="btn-code" target="_blank">Voir le code</a>
    </div>
  </div>

<?php require '../includes/footer.php'; ?>
