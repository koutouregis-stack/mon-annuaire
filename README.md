# Annuaire Burkina

## Configuration locale

Configurez les variables d'environnement PHP `DB_HOST`, `DB_NAME`, `DB_USER` et `DB_PASS`
pour la connexion MySQL, ou créez `includes/config.local.php` (ignoré par Git) qui retourne
un tableau associatif avec ces mêmes clés. Utilisez un compte MySQL dédié et limité en
production, pas `root`. `APP_DEBUG` doit rester désactivé (ou absent) hors développement.
Les réponses PHP ajoutent une CSP avec nonce pour le script inline de l'accueil, une
protection anti-framing, et les icônes de catégorie sont limitées à des noms de classe
Bootstrap Icons sûrs.

Après avoir importé `install.sql`, créez le premier administrateur depuis une console PHP,
jamais depuis le navigateur. Définissez `INITIAL_ADMIN_USERNAME`, `INITIAL_ADMIN_EMAIL`
et `INITIAL_ADMIN_PASSWORD` (12 caractères minimum), puis lancez `php create_admin.php`.
Le script refuse l'accès HTTP et ne remplace jamais un administrateur existant.

