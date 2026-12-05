<?php
require_once 'includes/config.php';

$listing = new Listing();
$category = new Category();

$categories = $category->getMainCategories(10);
$featuredListings = $listing->getFeatured(6);
$recentListings = $listing->getAll(6, 0, 'active');
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= SITE_DESCRIPTION ?>">
    <title><?= SITE_NAME ?> - <?= SITE_DESCRIPTION ?></title>

    <!-- fluid-marquee CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fluid-marquee/dist/fluid-marquee.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>assets/css/style.css">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= SITE_URL ?>">
                <i class="bi bi-compass-fill text-success"></i> <?= SITE_NAME ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="<?= SITE_URL ?>">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>toutes.php">Toutes les entreprises</a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>soumettre.php">Soumettre</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>a-propos.php">À propos</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>contact.php">Contact</a></li>

                    <?php if (!isLoggedIn()): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>register.php"><i
                                    class="bi bi-person-plus"></i> S'inscrire</a></li>
                    <?php endif; ?>

                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['user_username']) ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <?php if (isAdmin()): ?>
                                    <li><a class="dropdown-item" href="<?= SITE_URL ?>admin/"><i class="bi bi-speedometer2"></i>
                                            Tableau de bord</a></li>
                                <?php endif; ?>
                                <li><a class="dropdown-item" href="<?= SITE_URL ?>client/"><i
                                            class="bi bi-speedometer2"></i> Mon espace</a></li>
                                <li><a class="dropdown-item" href="<?= SITE_URL ?>client/mes-soumissions.php"><i
                                            class="bi bi-list"></i> Mes soumissions</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item text-danger" href="<?= SITE_URL ?>admin/logout.php"><i
                                            class="bi bi-box-arrow-right"></i> Déconnexion</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="<?= SITE_URL ?>admin/login.php"><i
                                    class="bi bi-lock"></i> Connexion</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-section py-5" style="background: linear-gradient(135deg, #009E49 0%, #007a39 100%);">
        <div class="container text-center text-white py-5">
            <h1 class="display-4 fw-bold">Trouvez les entreprises et sites du Burkina Faso</h1>
            <p class="lead mb-4">Référencez gratuitement votre entreprise ou découvrez les acteurs locaux</p>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <form action="<?= SITE_URL ?>recherche.php" method="GET" class="d-flex">
                        <input type="text" name="q" class="form-control form-control-lg rounded-start-pill"
                            placeholder="Rechercher une entreprise..."
                            style="border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                        <button type="submit" class="btn btn-light btn-lg rounded-end-pill px-4"
                            style="box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                            <i class="bi bi-search"></i> Rechercher
                        </button>
                    </form>
                </div>
            </div>
            <div class="mt-4">
                <span class="badge bg-white text-dark me-2 p-2"><i class="bi bi-building text-success"></i>
                    <?= $listing->count('active') ?> entreprises</span>
                <span class="badge bg-white text-dark me-2 p-2"><i class="bi bi-tags text-success"></i>
                    <?= count($categories) ?> catégories</span>
            </div>
        </div>
    </section>

    <!-- ============ ROULEAU ICI ============ -->
    <section class="py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="bi bi-grid-3x3-gap-fill text-success"></i> Catégories principales</h2>
                <a href="<?= SITE_URL ?>toutes.php" class="btn btn-outline-success btn-sm">Voir toutes <i
                        class="bi bi-arrow-right"></i></a>
            </div>

            <div class="fluid-marquee" data-fluid-marquee-infinite data-fluid-marquee-draggable
                data-fluid-marquee-speed="60">

                <?php foreach ($categories as $cat): ?>
                    <a href="<?= SITE_URL ?>categorie.php?slug=<?= $cat['slug'] ?>"
                        class="fluid-marquee-item rouleau-carte">
                        <i class="bi <?= getCategoryIcon($cat['icon']) ?> rouleau-icone"></i>
                        <h5 class="rouleau-titre"><?= htmlspecialchars($cat['name']) ?></h5>
                        <p class="rouleau-texte"><?= htmlspecialchars($cat['description'] ?? '') ?></p>
                        <span class="rouleau-badge">
                            <?= $category->countListings($cat['id'], 'active') ?> entreprise(s)
                        </span>
                    </a>
                <?php endforeach; ?>

            </div>
        </div>
    </section>

    <?php if (!empty($featuredListings)): ?>
        <section class="py-5 bg-light">
            <div class="container">
                <h2 class="mb-4"><i class="bi bi-star-fill text-warning"></i> Entreprises en vedette</h2>
                <div class="row g-4">
                    <?php foreach ($featuredListings as $listing): ?>
                        <div class="col-md-4 col-lg-4">
                            <div class="card h-100 border-0 shadow-sm listing-card">
                                <?php if ($listing['logo']): ?>
                                    <img src="<?= SITE_URL ?>uploads/logos/<?= $listing['logo'] ?>" class="card-img-top"
                                        alt="<?= htmlspecialchars($listing['name']) ?>" style="height: 200px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                        <i class="bi-building" style="font-size: 4rem; color: #ddd;"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="card-body">
                                    <h5 class="card-title fw-bold"><?= htmlspecialchars($listing['name']) ?></h5>
                                    <p class="card-text text-muted small"><i class="bi bi-tag"></i>
                                        <?= htmlspecialchars($listing['category_name'] ?? 'Non catégorisé') ?></p>
                                    <p class="card-text"><?= htmlspecialchars(truncate($listing['description'] ?? '', 80)) ?>
                                    </p>
                                    <a href="<?= SITE_URL ?>fiche.php?slug=<?= $listing['slug'] ?>"
                                        class="btn btn-success btn-sm">Voir la fiche</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <section class="py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="bi bi-clock-history text-success"></i> Dernières entreprises ajoutées</h2>
            </div>
            <?php if (empty($recentListings)): ?>
                <div class="text-center py-5">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body py-5">
                            <i class="bi bi-building fs-1 d-block mb-3 text-muted"></i>
                            <h4 class="text-muted">Aucune entreprise référencée</h4>
                            <a href="<?= SITE_URL ?>soumettre.php" class="btn btn-success mt-3">Soumettre une entreprise</a>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($recentListings as $listing): ?>
                        <div class="col-md-4 col-lg-4">
                            <div class="card h-100 border-0 shadow-sm listing-card">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold"><?= htmlspecialchars($listing['name']) ?></h5>
                                    <a href="<?= SITE_URL ?>fiche.php?slug=<?= $listing['slug'] ?>"
                                        class="btn btn-outline-success btn-sm">Voir la fiche</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <footer class="bg-dark text-white py-5">
        <div class="container text-center">
            <p class="text-muted small mb-0">© <?= date('Y') ?> <?= SITE_NAME ?> - Tous droits réservés</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script nonce="<?= htmlspecialchars(CSP_NONCE, ENT_QUOTES, 'UTF-8') ?>">
        (function() {
            // ============================================
            // CONFIGURATION
            // ============================================
            const VITESSE_AUTO = -0.5; // Vitesse (px par image). Plus grand = plus rapide.
            const FROTTEMENT = 0.92; // Inertie après relâchement (0.9 = s'arrête vite)
            const SEUIL_INERTIE = 0.1; // Vitesse mini avant de reprendre l'auto
            const REPETITIONS = 3;

            const donnees = <?= json_encode(array_map(function ($cat) use ($category) {
                                return [
                                    'titre' => $cat['name'],
                                    'texte' => $cat['description'] ?? 'Découvrez nos entreprises',
                                    'icone' => getCategoryIcon($cat['icon']),
                                    'count' => $category->countListings($cat['id'], 'active'),
                                    'lien'  => SITE_URL . 'categorie.php?slug=' . $cat['slug']
                                ];
                            }, $categories), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;

            if (donnees.length === 0) return;

            const conteneur = document.getElementById('rouleau-conteneur');
            const piste = document.getElementById('rouleau-piste');
            if (!conteneur || !piste) return;

            let posX = 0;
            let vitesse = VITESSE_AUTO;
            let estEnDrag = false;
            let startX = 0;
            let lastX = 0;
            let largeurCycle = 0;

            // --- GÉNÉRATION DES CARTES ---
            for (let i = 0; i < REPETITIONS; i++) {
                donnees.forEach(data => {
                    const carte = document.createElement('a');
                    carte.href = data.lien;
                    carte.className = 'rouleau-carte';
                    carte.addEventListener('click', (e) => {
                        if (Math.abs(lastX - startX) > 5) e.preventDefault();
                    });
                    const icone = document.createElement('i');
                    icone.className = `bi ${data.icone} rouleau-icone`;
                    const titre = document.createElement('h5');
                    titre.className = 'rouleau-titre';
                    titre.textContent = data.titre;
                    const texte = document.createElement('p');
                    texte.className = 'rouleau-texte';
                    texte.textContent = data.texte;
                    const badge = document.createElement('span');
                    badge.className = 'rouleau-badge';
                    badge.textContent = `${data.count} entreprise${data.count > 1 ? 's' : ''}`;
                    carte.appendChild(icone);
                    carte.appendChild(titre);
                    carte.appendChild(texte);
                    carte.appendChild(badge);
                    piste.appendChild(carte);
                });
            }

            // --- CALCUL DE LA LARGEUR DU CYCLE ---
            setTimeout(() => {
                const cartesOriginales = piste.children.length / REPETITIONS;
                if (cartesOriginales > 0) {
                    const carteStyle = window.getComputedStyle(piste.children[0]);
                    const largeurCarte = parseFloat(carteStyle.width);
                    const gap = parseFloat(window.getComputedStyle(piste).gap) || 20;
                    largeurCycle = (largeurCarte + gap) * cartesOriginales;
                    posX = -largeurCycle;
                    piste.style.transform = `translateX(${posX}px)`;
                }
            }, 50);

            // --- GESTION SOURIS ---
            conteneur.addEventListener('mousedown', (e) => {
                estEnDrag = true;
                vitesse = 0;
                startX = e.clientX;
                lastX = e.clientX;
                conteneur.style.cursor = 'grabbing';
            });

            window.addEventListener('mousemove', (e) => {
                if (!estEnDrag) return;
                const deltaX = e.clientX - lastX;
                posX += deltaX;
                // On stocke la force du mouvement pour l'inertie
                vitesse = deltaX;
                lastX = e.clientX;
                piste.style.transform = `translateX(${posX}px)`;
            });

            window.addEventListener('mouseup', () => {
                if (estEnDrag) {
                    estEnDrag = false;
                    conteneur.style.cursor = 'grab';
                }
            });

            // --- GESTION TACTILE ---
            conteneur.addEventListener('touchstart', (e) => {
                estEnDrag = true;
                vitesse = 0;
                startX = e.touches[0].clientX;
                lastX = e.touches[0].clientX;
            }, {
                passive: true
            });

            window.addEventListener('touchmove', (e) => {
                if (!estEnDrag) return;
                const deltaX = e.touches[0].clientX - lastX;
                posX += deltaX;
                vitesse = deltaX;
                lastX = e.touches[0].clientX;
                piste.style.transform = `translateX(${posX}px)`;
            }, {
                passive: true
            });

            window.addEventListener('touchend', () => estEnDrag = false);

            // --- MOLETTE ---
            conteneur.addEventListener('wheel', (e) => {
                if (Math.abs(e.deltaX) > Math.abs(e.deltaY)) {
                    e.preventDefault();
                    posX -= e.deltaX;
                    piste.style.transform = `translateX(${posX}px)`;
                }
            }, {
                passive: false
            });

            // --- ANIMATION (Méthode image par image ultra stable) ---
            function animate() {
                if (!estEnDrag) {
                    // Si on a de l'inertie
                    if (Math.abs(vitesse) > SEUIL_INERTIE) {
                        vitesse *= FROTTEMENT;
                        posX += vitesse;
                    } else {
                        // Retour à la vitesse automatique
                        vitesse = VITESSE_AUTO;
                        posX += vitesse;
                    }

                    // Boucle infinie
                    if (largeurCycle > 0) {
                        if (posX <= -largeurCycle * 2) {
                            posX += largeurCycle;
                        } else if (posX > 0) {
                            posX -= largeurCycle;
                        }
                    }
                    piste.style.transform = `translateX(${posX}px)`;
                }
                requestAnimationFrame(animate);
            }

            requestAnimationFrame(animate);
        })();
    </script>
    <!-- fluid-marquee JS -->
    <script src="https://cdn.jsdelivr.net/npm/fluid-marquee/dist/fluid-marquee.min.js"></script>
</body>

</html>