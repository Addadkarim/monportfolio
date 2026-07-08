<?php
$pageTitle = 'Karma - Détails';
require '../includes/header.php';
?>

  <div class="detail-projet">
    <a href="index.php#projets" class="btn-retour">← Retour aux projets</a>

    <p class="section-tag">// PROJET ÉCOLE · Site Vitrine</p>
    <h2>Site Vitrine "Karma"</h2>

    <img src="assets/projets/karma.png" alt="Capture du projet Karma" class="detail-img">

    <div class="detail-bloc">
      <h2>RÉCAPITULATIF – Projet KARMA </h2>
      <h4>Réalisation, dans le cadre de ma première année de BTS SIO, d'une landing page responsive dédiée à une marque fictive de prêt-à-porter de luxe. Ce projet m'a permis de consolider mes compétences techniques en intégration et développement web front-end.</h4>
    </div>

    <div class="detail-bloc">
      <h4>Notions travaillées</h4>
      <p><strong>Contexte</strong></p>
      <ul>
        Réalisé dans le cadre du module de développement web, ce projet consistait à concevoir une page d'accueil statique et esthétique. L'intégration du framework Bootstrap a permis d'assurer une parfaite responsivité sur tous les types d'écrans (mobile, tablette et desktop).
      </ul>
      <p><strong>Outils utilisés</strong></p>
      <ul>
        <li>HTML5 pour la structure sémantique.</li>
        <li>CSS3 pour le style et la mise en page.</li>
        <li>Bootstrap 5 pour l'interface responsive.</li>
      </ul>
      <p><strong>Conclusion</strong></p>
      <ul>
        Ce projet a constitué une introduction concrète aux standards du web moderne. Il m'a permis de consolider mes compétences en HTML5/CSS3 et de maîtriser le framework Bootstrap pour le développement rapide d'interfaces responsive. La principale complexité a résidé dans l'optimisation de la compatibilité cross-browser, un défi formateur qui a renforcé mes compétences en débogage CSS.
      </ul>
    </div>


    <div class="projet-btns">
      <a href="/Promo321/info/cours_info_shapeche/projet__30_01/index.php" class="btn-voir" target="_blank">Voir le projet</a>
      <a href="<?= $githubRepos['karma'] ?>" class="btn-code" target="_blank">Voir le code</a>
    </div>
  </div>

<?php require '../includes/footer.php'; ?>
