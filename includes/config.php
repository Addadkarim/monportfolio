<?php
$path = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
if (preg_match('#/details$#', $path)) $path = dirname($path);
$base = rtrim($path, '/') . '/';

$githubUser = 'Addadkarim';
$githubRepos = [
  'karma'       => 'https://github.com/Addadkarim/karma-vitrine',
  'gestion'     => 'https://github.com/Addadkarim/gestion-finance',
  'sport'       => 'https://github.com/Addadkarim/gestion-salle-sport',
  'clubsportif' => 'https://github.com/Addadkarim/club-sportif',
  'wordpress'   => 'https://github.com/Addadkarim/projet-wordpress-promo',
  'freelanceit' => 'https://github.com/Addadkarim/freelance-it',
  'snowglide'   => 'https://github.com/Addadkarim/snowglide',
  'portfolio'   => 'https://github.com/Addadkarim/monportfolio',
];

$ghIcon = '<svg class="icon-github" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0 0 24 12c0-6.63-5.37-12-12-12z"/></svg>';

$assets = __DIR__ . '/../assets';
if (!is_dir($assets)) mkdir($assets, 0777, true);
foreach ([['C:/Users/moham/OneDrive/Bureau/pp.jpg', 'photo.jpg'], ['C:/Users/moham/OneDrive/Bureau/cv.pdf', 'cv.pdf']] as [$src, $name]) {
    if (!file_exists("$assets/$name") && file_exists($src)) copy($src, "$assets/$name");
}
