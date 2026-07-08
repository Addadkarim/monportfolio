<?php
$pageTitle = 'Gestion Salle de Sport - Détails';
require '../includes/header.php';
?>

  <div class="detail-projet">
    <a href="index.php#projets" class="btn-retour">← Retour aux projets</a>

    <p class="section-tag">// PROJET ÉCOLE · Projet 30_01</p>
    <h2>Gestion Salle de Sport</h2>

    <img src="assets/projets/sport.png" alt="Capture du projet Gestion Salle de Sport" class="detail-img">

    <div class="detail-bloc">
      <h3>RÉCAPITULATIF – Projet SPORT (Projet 30_01)</h3>
      <h4>Fonctionnalités implémentées — CRUD</h4>
      <ul class="crud-list">
        <li><strong>CREATE</strong> : Fonctionnel</li>
        <li><strong>READ (liste complète)</strong> : Fonctionnel</li>
        <li><strong>READ BY ID</strong> : Fonctionnel</li>
        <li><strong>DELETE</strong> : Fonctionnel</li>
        <li><strong>UPDATE</strong> : En cours</li>
      </ul>
    </div>

    <div class="detail-bloc">
      <h4>Notions travaillées</h4>
      <p><strong>Gestion des relations SQL (Foreign Key, jointures…)</strong></p>
      <ul>
        <li>Mise en place et utilisation de clés étrangères</li>
        <li>Compréhension des relations entre tables (1-N, N-N)</li>
        <li>Manipulation via JOIN, INNER JOIN, LEFT JOIN…</li>
      </ul>
      <p><strong>Manipulation de tableaux en PHP</strong></p>
      <ul>
        <li>Parcours avec <code>foreach</code></li>
        <li>Traitement des données issues de la base (fetch / fetchAll)</li>
        <li>Structuration des données pour l'affichage</li>
      </ul>
      <p><strong>Différents types de requêtes SQL</strong></p>
      <ul>
        <li>SELECT, SELECT WHERE, COUNT(), DELETE, INSERT</li>
        <li>Apprentissage des requêtes préparées (sécurité)</li>
        <li>Filtres, conditions, tri (ORDER BY, LIMIT…)</li>
      </ul>
      <p><strong>Architecture MVC</strong></p>
      <ul>
        <li><strong>Models</strong> → Requêtes SQL & logique métier</li>
        <li><strong>Views</strong> → HTML / affichage</li>
        <li><strong>Controllers</strong> → Traitement, redirection, contrôles</li>
      </ul>
      <p>Projet structuré et maintenable.</p>
      <p><strong>Système de Routing</strong></p>
      <ul>
        <li>Gestion des pages par un contrôleur central</li>
        <li>Chargement dynamique selon <code>$_GET['page']</code></li>
        <li>URL propres et organisation du code</li>
      </ul>
    </div>

    <div class="detail-bloc">
      <h4>Résultat global</h4>
      <p>Un projet complet et structuré, idéal comme base réutilisable pour tes futurs projets. Il couvre les fondamentaux du développement web PHP/MySQL :</p>
      <ul>
        <li>CRUD complet</li>
        <li>MVC</li>
        <li>Requêtes SQL variées</li>
        <li>Sécurité (requêtes préparées)</li>
        <li>Routing</li>
        <li>Organisation propre du code</li>
      </ul>
    </div>

    <div class="projet-btns">
      <a href="/Promo321/info/cours_info_shapeche/projet__30_01/index.php" class="btn-voir" target="_blank">Voir le projet</a>
      <a href="<?= $githubRepos['sport'] ?>" class="btn-code" target="_blank">Voir le code</a>
    </div>
  </div>

<?php require '../includes/footer.php'; ?>
