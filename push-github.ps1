# Publie tous les projets du portfolio sur GitHub (compte Addadkarim)
# 1) Ouvre PowerShell ici
# 2) gh auth login
# 3) .\push-github.ps1

$gh = "C:\Program Files\GitHub CLI\gh.exe"
$root = Split-Path $PSScriptRoot -Parent

$gitignore = @"
.idea/
.vscode/
*.log
.env
Thumbs.db
desktop.ini
"@

$projets = @(
  @{ repo = "karma-vitrine";        path = "info\cours_info_shapeche\sitemodifi*\sitemodifi*"; desc = "Site vitrine Karma - HTML CSS" },
  @{ repo = "gestion-finance";      path = "info\cours_info_shapeche\jeudi4dec #3";            desc = "Gestion finances personnelles - PHP MySQL Bootstrap" },
  @{ repo = "gestion-salle-sport";  path = "info\cours_info_shapeche\projet__30_01";         desc = "Gestion salle de sport MVC - PHP MySQL" },
  @{ repo = "club-sportif";         path = "info\cours_info_shapeche\Projetsport\Projetsport"; desc = "Gestion club sportif MVC - PHP MySQL" },
  @{ repo = "projet-wordpress-promo"; path = "github-export\projet-wordpress-promo";          desc = "Projet WordPress promo CFA" },
  @{ repo = "freelance-it";         path = "info\cours_info_shapeche\freelanceIT";           desc = "Plateforme freelance IT - PHP MySQL" },
  @{ repo = "snowglide";            path = "snow_script-master";                             desc = "Extension Chrome ServiceNow SNowGlide" },
  @{ repo = "monportfolio";        path = "monportfolio";                                   desc = "Portfolio BTS SIO SLAM - PHP HTML CSS" }
)

& $gh auth status 2>$null
if ($LASTEXITCODE -ne 0) {
  Write-Host "Connecte-toi d'abord : gh auth login" -ForegroundColor Yellow
  exit 1
}

foreach ($p in $projets) {
  $dir = Get-Item (Join-Path $root $p.path) -ErrorAction SilentlyContinue | Select-Object -First 1 -ExpandProperty FullName
  if (-not $dir) { Write-Host "SKIP $($p.repo) - dossier introuvable" -ForegroundColor Red; continue }

  Write-Host "`n=== $($p.repo) ===" -ForegroundColor Cyan
  Set-Location $dir

  if (-not (Test-Path ".gitignore")) { Set-Content -Path ".gitignore" -Value $gitignore -Encoding UTF8 }

  if (-not (Test-Path ".git")) {
    git init -b main | Out-Null
    git add -A
    git commit -m "Premier commit - $($p.desc)" | Out-Null
  } else {
    git add -A
    git diff --cached --quiet
    if ($LASTEXITCODE -ne 0) { git commit -m "Mise a jour portfolio" | Out-Null }
  }

  $exists = & $gh repo view "Addadkarim/$($p.repo)" 2>$null
  if ($LASTEXITCODE -ne 0) {
    & $gh repo create "Addadkarim/$($p.repo)" --public --source=. --remote=origin --push --description $p.desc
  } else {
    git remote remove origin 2>$null
    git remote add origin "https://github.com/Addadkarim/$($p.repo).git"
    git push -u origin main --force
  }
}

Write-Host "`nTermine ! Verifie : https://github.com/Addadkarim" -ForegroundColor Green
