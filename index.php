<?php
$pageTitle = 'Karim ADDAD - Portfolio';
$messageEnvoye = ($_SERVER['REQUEST_METHOD'] === 'POST');
require 'includes/header.php';

$skills = [
  'Langages & BDD' => ['PHP'=>75, 'SQL'=>78, 'JavaScript'=>80, 'Python'=>75, 'Java'=>70],
  'Web & Frameworks' => ['HTML5'=>90, 'CSS3'=>70, 'Bootstrap'=>75, 'Architecture MVC'=>80],
  'Outils & Infra' => ['Git & GitHub'=>75, 'ServiceNow'=>85, 'GLPI'=>80, 'Active Directory'=>80, 'PowerShell / Bash'=>70],
];

$projets = [
  ['img'=>'Karma.png', 'alt'=>'Karma', 'titre'=>'Site Vitrine "Karma"', 'tech'=>'HTML · CSS', 'desc'=>'Site vitrine pour une boutique de vêtements de luxe.', 'url'=>'/Promo321/info/cours_info_shapeche/sitemodifié/sitemodifié/', 'code'=>$githubRepos['karma'], 'details'=>'details/karma.php', 'cat'=>'ecole', 'annee'=>'1'],
  ['img'=>'gestion.png', 'alt'=>'AutoVente', 'titre'=>'Projet Gestion finance', 'tech'=>'HTML · CSS · Bootstrap', 'desc'=>'Application web permettant de gérer ses finances personnelles.', 'url'=>'http://127.0.0.1/promo321/info/cours_info_shapeche/jeudi4dec%20%233/', 'code'=>$githubRepos['gestion'], 'details'=>'details/gestion.php', 'cat'=>'ecole', 'annee'=>'1'],
  ['img'=>'sport.png', 'alt'=>'Gestion Salle de Sport', 'titre'=>'Gestion Salle de Sport', 'tech'=>'PHP · MySQL · HTML · CSS', 'desc'=>'Gestion des membres, coachs, sports et inscriptions en MVC.', 'url'=>'/Promo321/info/cours_info_shapeche/projet__30_01/index.php', 'code'=>$githubRepos['sport'], 'details'=>'details/sport.php', 'cat'=>'ecole', 'annee'=>'1'],
  ['img'=>'projet_club_sportif.jpg', 'alt'=>'Club Sportif', 'titre'=>"PROJET — GESTION D'UN CLUB SPORTIF", 'tech'=>'PHP · Bootstrap · MySQL', 'desc'=>'Site sportif avec gestion d\'activités en MVC.', 'url'=>'/Promo321/info/cours_info_shapeche/Projetsport/Projetsport/', 'code'=>$githubRepos['clubsportif'], 'details'=>'details/clubsportif.php', 'cat'=>'ecole', 'annee'=>'1'],
  ['img'=>'wordpress.png', 'alt'=>'WORDPRESS', 'titre'=>'Projet - WORDPRESS', 'tech'=>'WORDPRESS', 'desc'=>'Site de la promo', 'url'=>'http://e-enseignant.duckdns.org/', 'code'=>$githubRepos['wordpress'], 'details'=>'details/wordpress.php', 'cat'=>'ecole', 'annee'=>'1'],
  ['img'=>'FreelanceIT.png', 'alt'=>'FreelanceIT', 'titre'=>'FreelanceIT', 'tech'=>'PHP · MySQL', 'desc'=>'Plateforme de gestion de missions freelance.', 'url'=>'/Promo321/info/cours_info_shapeche/freelanceIT/index.php', 'code'=>$githubRepos['freelanceit'], 'details'=>'#', 'cat'=>'ecole', 'annee'=>'1'],
  ['img'=>'chrome.png', 'alt'=>'SNowGlide', 'titre'=>'SNowGlide — Alliance Automotive Group', 'tech'=>'JavaScript · HTML · CSS · JSON · Bootstrap · Git', 'desc'=>'SNow Glide est une extension Chrome ajoutant quelques fonctionnalités aux formulaires de création de tickets incident sur Service Now : remplissage automatique du title, remplissage automatique du ticket pour les sujets redondants.', 'url'=>'/Promo321/snow_script-master/docs/', 'code'=>$githubRepos['snowglide'], 'details'=>'details/snowglide.php', 'cat'=>'entreprise'],
  ['img'=>'portfolio.png', 'alt'=>'Portfolio', 'titre'=>'Ce portfolio', 'tech'=>'HTML · CSS · PHP', 'desc'=>'Site vitrine one-page pour présenter mon profil.', 'url'=>'#accueil', 'code'=>$githubRepos['portfolio'], 'details'=>'#', 'cat'=>'perso'],
];

$veilles = [
  ['tag'=>'Youtube', 'titre'=>'Chaînes tech françaises', 'texte'=>'Micode, Underscore_, Leotechmaker, Grafikart, Jojol - ma sélection de créateurs tech francophones, de la vulgarisation au tuto concret.'],
  ['tag'=>'Community', 'titre'=>'Reddit — subreddits dev', 'texte'=>'r/programming, r/webdev, r/learnprogramming... Les discussions techniques en temps réel, souvent bien plus utiles qu\'un article.'],
  ['tag'=>'IA & Recherche', 'titre'=>'Perplexity Thinking', 'texte'=>'Pour la recherche technique approfondie et la veille ciblée, Perplexity remplace désormais une bonne partie des moteurs traditionnels.'],
  ['tag'=>'Presse tech', 'titre'=>'macOS & iOS — actualité Apple', 'texte'=>'Ma veille est centrée sur l\'écosystème Apple : sorties, mises à jour, nouveautés logicielles et tendances autour de macOS et iOS.'],
];

$competences = [
  'Développement' => ['Python','JavaScript','HTML / CSS / PHP','Automatisation'],
  'Support & Ticketing' => ['ServiceNow','GLPI','Support N1/N2','Gestion d\'incidents'],
  'Systèmes & Réseaux' => ['Active Directory','GPO','Diagnostic réseau','Masterisation'],
  'Déploiement & Parc IT' => ['Déploiement postes','Images système','Maintenance matérielle','Gestion de crise P1'],
];
?>

  <section id="accueil" class="hero">
    <div class="hero-wrap">
      <div class="hero-text">
        <p class="hero-label">Bonjour, je m'appelle</p>
        <h1>Karim <span>ADDAD</span></h1>
        <p class="hero-role">Étudiant BTS SIO - Option SLAM</p>
        <p class="hero-desc">Je transforme vos idées en expériences numériques modernes et résilientes. Spécialisé en HTML, CSS, PHP, JavaScript et Python.</p>
        <div class="hero-btns">
          <a href="#projets" class="btn btn-fill">Voir mes projets</a>
          <a href="#contact" class="btn btn-outline">Me contacter</a>
          <a href="assets/cv.pdf" class="btn btn-outline" download>Télécharger CV</a>
        </div>
      </div>
      <div class="hero-photo">
        <img src="assets/photo.jpg" alt="Karim ADDAD" class="photo">
      </div>
    </div>
  </section>

  <section id="apropos">
    <p class="section-tag">À propos</p>
    <h2>À propos de moi</h2>
    <div class="about-intro card">
      <p>Développeur web en formation, je suis animé par l'envie de créer des solutions digitales utiles et bien construites. Maîtrisant <strong>HTML, CSS, PHP, JavaScript, Python</strong> et <strong>Java</strong>, je transforme les idées en applications concrètes.</p>
      <p>En <strong>BTS SIO option SLAM</strong> au CFA INSTA, j'allie développement et systèmes informatiques pour concevoir des projets solides.</p>
    </div>

    <h3 class="subtitle">Le BTS SIO et mon option</h3>
    <div class="sio-grid">
      <div class="sio-card card">
        <h4>Option SISR</h4>
        <span class="sio-desc">Solutions d'Infrastructure, Systèmes et Réseaux</span>
        <ul>
          <li>Administration, sécurisation et supervision des systèmes et réseaux</li>
          <li>Déploiement et maintenance des équipements d'interconnexion</li>
          <li>Gestion des incidents et assistance utilisateur</li>
          <li>Détection et investigation des incidents de sécurité</li>
        </ul>
      </div>
      <div class="sio-card sio-card--active card">
        <span class="sio-badge">Mon option</span>
        <h4>Option SLAM</h4>
        <span class="sio-desc">Solutions Logicielles et Applications Métiers</span>
        <ul>
          <li>Analyse des besoins utilisateurs et spécifications techniques</li>
          <li>Développement et sécurisation de solutions applicatives</li>
          <li>Gestion du patrimoine applicatif</li>
          <li>Documentation des solutions</li>
        </ul>
      </div>
    </div>

    <div class="sio-why card">
      <h4>Pourquoi j'ai choisi le SLAM</h4>
      <p>J'ai orienté mon BTS SIO vers l'option SLAM parce que je voulais apprendre à concevoir et développer des applications de bout en bout, et pas seulement administrer une infrastructure existante. Le développement me permet de créer des outils concrets, d'automatiser des tâches grâce au scripting, et de comprendre en profondeur la logique derrière chaque application. Cette option correspond à ma double compétence développement / systèmes et à mon envie de construire des solutions plutôt que seulement les maintenir.</p>
    </div>

    <h3 class="subtitle">Formation</h3>
    <div class="formation-list">
      <div class="formation-item card"><h4>CFA INSTA — BTS SIO</h4><span>Paris · Depuis 2025</span></div>
      <div class="formation-item card"><h4>Sorbonne — Faculté des Sciences</h4><span>Licence 1 & 2 Informatique · Paris · 2023 – 2025</span></div>
      <div class="formation-item card"><h4>Lycée — Baccalauréat Scientifique</h4><span>Oran · 2021 – 2022</span></div>
    </div>

    <h3 class="subtitle">Langues</h3>
    <div class="langues">
      <span class="lang-badge">Français — C1</span>
      <span class="lang-badge">Anglais — B2</span>
      <span class="lang-badge">Arabe — C2</span>
    </div>
  </section>

  <section id="competences">
    <p class="section-tag">Compétences</p>
    <h2 class="title-accent">Mes Compétences</h2>
    <p class="intro-text">Niveau estimé sur les technologies que j'utilise au quotidien.</p>
    <div class="skills-categories">
      <?php foreach ($skills as $cat => $items): ?>
      <div class="skill-category card">
        <h3 class="skill-category-title"><?= $cat ?></h3>
        <?php foreach ($items as $nom => $niveau): ?>
        <div class="skill-row">
          <div class="skill-info"><span><?= $nom ?></span><span><?= $niveau ?>%</span></div>
          <div class="skill-bar"><div class="skill-bar-fill" data-level="<?= $niveau ?>"></div></div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </section>

  <section id="entreprise">
    <p class="section-tag">Expériences</p>
    <h2>Entreprise - Mes stages</h2>

    <div class="exp exp-aag card">
      <div class="exp-top">
        <img src="assets/entreprise/AAG.webp" alt="Alliance Automotive Group" class="company-logo">
        <div>
          <span class="company-tag">Alliance Automotive Group</span>
          <span class="exp-date">Stage · Levallois-Perret · Fév. 2026 – Mai 2026</span>
        </div>
      </div>
      <div class="stats">
        <span>+4 500 collaborateurs</span><span>+1 000 points de vente FR</span><span>10+ pays</span><span>3,4 Mds € CA</span>
      </div>
      <div class="company-box">Distributeur de pièces détachées automobiles, filiale de <strong>Genuine Parts Company (GPC)</strong>. Présent dans <strong>11 pays européens</strong>, la filiale française compte <strong>+4 500 collaborateurs</strong>, <strong>+1 000 points de vente</strong> et réalise <strong>3,4 Mds € de CA</strong>.</div>
      <h3 class="role-title">Technicien support niveau 1 et 2</h3>
      <p class="role-context">Au sein de la <strong>DSI de la filiale Française</strong>, intégré à l'équipe Service Desk — périmètre national (régions Nord/Île-de-France ; Ouest/Bretagne ; Ouest/Manche ; Sud-Est/Sud ; Est).</p>
      <p class="label-tasks"><strong>Mes tâches :</strong></p>
      <ul>
        <li>Traitement et qualification des tickets via <strong>ServiceNow</strong> (incidents, demandes de service)</li>
        <li>Développement de <strong>SNowGlide</strong>, extension Chrome pour automatiser le remplissage des formulaires SNOW</li>
        <li>Administration <strong>Active Directory</strong> : comptes, groupes, droits d'accès</li>
        <li>Support <strong>niveau 1 / niveau 2</strong> : résolution ou escalade vers l'équipe spécialisée</li>
        <li>Assistance sur les <strong>logiciels métier</strong> liés à la distribution automobile</li>
        <li>Participation aux opérations de <strong>déploiement IT</strong> : postes, périphériques, images système</li>
        <li>Réaction aux <strong>incidents majeurs (P1)</strong> : cellule de crise et suivi de la panne</li>
      </ul>
    </div>

    <div class="exp exp-mso card">
      <span class="company-tag">Mairie de Saint-Ouen</span>
      <span class="exp-date">Stage · Saint-Ouen · Jan. 2023 – Mai 2023</span>
      <h3 class="role-title">Technicien support informatique</h3>
      <p class="exp-label"><strong>CONTEXTE</strong></p>
      <p>Stage au sein de la Direction des Systèmes d'Information pour un parc informatique de <strong>20+ agents</strong> municipaux.</p>
      <p class="exp-label"><strong>SERVICES</strong></p>
      <p>Support utilisateurs, administration réseau et gestion du parc informatique de la mairie.</p>
      <p class="exp-label"><strong>MES TÂCHES</strong></p>
      <ul>
        <li>Résolution d'incidents <strong>N1/N2</strong> via <strong>GLPI</strong></li>
        <li>Diagnostic réseau et gestion des droits utilisateurs via <strong>Active Directory (GPO)</strong></li>
        <li>Masterisation et intégration au domaine <strong>AD</strong> de <strong>15 postes</strong> informatiques en autonomie</li>
        <li>Création de <strong>scripts Python</strong> pour optimiser les tâches système</li>
      </ul>
    </div>

    <div class="competences-bloc card">
      <p class="section-tag">Compétences acquises</p>
      <h3>Compétences développées durant mes stages et ma formation</h3>
      <p class="competences-desc">Compétences techniques et humaines consolidées en entreprise (Alliance Automotive Group, Mairie de Saint-Ouen) et au CFA INSTA en BTS SIO SLAM.</p>
      <div class="comp-grid">
        <?php foreach ($competences as $titre => $tags): ?>
        <div class="comp-item">
          <h4><?= $titre ?></h4>
          <div class="comp-tags"><?php foreach ($tags as $t): ?><span><?= $t ?></span><?php endforeach; ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section id="projets">
    <p class="section-tag">Mes projets</p>
    <h2>Ce que j'ai construit</h2>
    <p class="projets-intro">Mes réalisations en développement web, classées par catégorie.</p>

    <div class="filtres">
      <button class="filtre active" data-cat="ecole">Projets de l'école</button>
      <button class="filtre" data-cat="entreprise">Projets de l'entreprise</button>
      <button class="filtre" data-cat="perso">Projets personnels</button>
    </div>
    <div class="filtres-annee" id="filtresAnnee">
      <button class="filtre-annee active" data-annee="1">1ère année</button>
      <button class="filtre-annee" data-annee="2">2ème année</button>
    </div>

    <div class="projets-carousel">
      <button type="button" class="carousel-arrow carousel-prev" id="projetsPrev" aria-label="Projet précédent">&#8249;</button>
      <div class="projets-carousel-viewport">
        <div class="projets-grid" id="projetsTrack">
      <?php foreach ($projets as $p):
        $hidden = ($p['cat'] !== 'ecole') ? ' hidden' : '';
        $annee = $p['annee'] ?? '1';
      ?>
      <article class="projet-card card" data-cat="<?= $p['cat'] ?>" data-annee="<?= $annee ?>"<?= $hidden ?>>
        <img src="assets/projets/<?= $p['img'] ?>" alt="<?= htmlspecialchars($p['alt']) ?>" class="projet-img">
        <div class="projet-body">
          <h4><?= $p['titre'] ?></h4>
          <p class="projet-tech"><?= $p['tech'] ?></p>
          <p><?= $p['desc'] ?></p>
          <div class="projet-btns">
            <a href="<?= $p['url'] ?>" class="btn-voir"<?= str_starts_with($p['url'], '#') ? '' : ' target="_blank"' ?>>Voir le projet</a>
            <a href="<?= $p['code'] ?>" class="btn-code" target="_blank"><?= $ghIcon ?> Voir le code</a>
            <a href="<?= $p['details'] ?>" class="btn-details">Détails</a>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
        </div>
      </div>
      <button type="button" class="carousel-arrow carousel-next" id="projetsNext" aria-label="Projet suivant">&#8250;</button>
    </div>
  </section>

  <section id="veille">
    <p class="section-tag">Veille technologique</p>
    <h2>Ce que je suis au quotidien</h2>
    <div class="veille-grid">
      <?php foreach ($veilles as $v): ?>
      <article class="veille-card card">
        <span class="veille-tag"><?= $v['tag'] ?></span>
        <h4><?= $v['titre'] ?></h4>
        <p><?= $v['texte'] ?></p>
      </article>
      <?php endforeach; ?>
    </div>
  </section>

  <section id="contact" class="contact-layout">
    <div class="contact-infos">
      <p class="section-tag">Contact</p>
      <h2>Me contacter</h2>
      <p>Une question ou une opportunité ? Envoyez-moi un message.</p>
      <div class="social-icons">
        <a href="https://github.com/Addadkarim" target="_blank" title="GitHub" class="social-link"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0 0 24 12c0-6.63-5.37-12-12-12z"/></svg></a>
        <a href="https://www.linkedin.com/in/karim-addad/" target="_blank" title="LinkedIn" class="social-link"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg></a>
        <a href="mailto:karimaddad1@yahoo.com" title="Email" class="social-link"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg></a>
      </div>
      <p class="contact-detail">Paris · 07 51 37 57 01</p>
    </div>

    <div class="contact-form-box card">
      <?php if ($messageEnvoye): ?><p class="form-success">Message envoyé ! Je vous répondrai bientôt.</p><?php endif; ?>
      <form method="post" action="#contact">
        <label>Nom et prénom</label><input type="text" name="nom" required>
        <label>Email</label><input type="email" name="email" required>
        <label>Message</label><textarea name="message" rows="5" required></textarea>
        <button type="submit" class="btn btn-fill btn-full">Envoyer</button>
      </form>
    </div>
  </section>

<?php require 'includes/footer.php'; ?>
