# Annuaire Burkina

Application PHP/MySQL pour référencer des entreprises et sites du Burkina Faso. Les visiteurs peuvent parcourir les fiches, catégories et résultats de recherche. Les utilisateurs inscrits peuvent soumettre une entreprise ; les administrateurs gèrent les soumissions, entreprises et catégories depuis l'espace d'administration.

## Prérequis

- PHP 8.x avec PDO MySQL et Fileinfo activés.
- MySQL ou MariaDB avec le moteur InnoDB.
- Apache ou un autre serveur web configuré pour PHP.

Avec WAMP, placez le dépôt dans `www\mon-annuaire` et démarrez Apache et MySQL.

## Installation locale

1. Créez la base et les tables en important [`install.sql`](./install.sql) dans MySQL. Ce script crée `annuaire_bf`, les tables, les catégories de départ et quelques fiches d'exemple. Il ne crée pas de compte administrateur.
2. Configurez la connexion à la base avec les variables d'environnement `DB_HOST`, `DB_NAME`, `DB_USER` et `DB_PASS`, ou créez `includes/config.local.php` (fichier ignoré par Git) :

   ```php
   <?php
   return [
       'DB_HOST' => 'localhost',
       'DB_NAME' => 'annuaire_bf',
       'DB_USER' => 'annuaire_app',
       'DB_PASS' => 'remplacer-par-un-secret-local',
       'APP_DEBUG' => false
   ];
   ```

   Les variables d'environnement `DB_*` prennent priorité sur les valeurs du fichier local. Sans configuration, l'application utilise `localhost`, la base `annuaire_bf`, l'utilisateur `root` et un mot de passe vide ; cette valeur par défaut convient uniquement si elle correspond à votre MySQL local.
3. Vérifiez `SITE_URL` dans [`includes/config.php`](./includes/config.php). La valeur par défaut correspond à `http://localhost/mon-annuaire/` ; adaptez-la si l'application est installée à une autre adresse.
4. Créez le premier administrateur depuis une console PHP, jamais depuis le navigateur. Dans PowerShell, définissez des valeurs propres à votre installation puis lancez le script :

   ```powershell
   $env:INITIAL_ADMIN_USERNAME = "admin"
   $env:INITIAL_ADMIN_EMAIL = "admin@example.com"
   $securePassword = Read-Host "Mot de passe admin (12 caractères minimum)" -AsSecureString
   $env:INITIAL_ADMIN_PASSWORD = (New-Object System.Net.NetworkCredential("", $securePassword)).Password
   php .\create_admin.php
   Remove-Item Env:\INITIAL_ADMIN_USERNAME, Env:\INITIAL_ADMIN_EMAIL, Env:\INITIAL_ADMIN_PASSWORD
   $securePassword.Dispose()
   ```

   Les variables `DB_*` doivent également être disponibles pour le processus PHP CLI ou configurées dans `includes/config.local.php`. Le script refuse les mots de passe de moins de 12 caractères, ne fonctionne pas via HTTP et ne remplace jamais un administrateur existant.
5. Ouvrez `SITE_URL` dans le navigateur. La connexion à l'administration est à l'adresse `SITE_URL/admin/login.php`.

> **Important :** `install.sql` est prévu pour une base neuve. Ne le réimportez pas sur une base déjà installée ; il ne s'agit pas d'un script de migration et les tables/données existantes ne sont pas protégées contre les doublons.

## Configuration et sécurité

- En production, utilisez un compte MySQL dédié avec les privilèges nécessaires, pas `root`. Gardez les mots de passe dans des variables d'environnement ou `includes/config.local.php`, jamais dans Git.
- Le mode debug est désactivé par défaut. `APP_DEBUG=1` l'active ; ne l'activez pas sur un site public.
- Le site émet une CSP, des en-têtes anti-framing, `X-Content-Type-Options` et une politique de référent. Les réponses sous `/admin/` sont marquées `no-store` pour éviter leur mise en cache.
- Les cookies de session utilisent `HttpOnly` et `SameSite=Lax`; l'identifiant de session est renouvelé après connexion. Activez HTTPS en production afin que le cookie soit marqué `Secure` et que les échanges soient chiffrés.
- Les formulaires qui modifient des données utilisent une protection CSRF. Les suppressions administratives passent par POST.
- Les logos acceptent JPG, PNG, GIF et WEBP jusqu'à 2 Mo. Les vérifications d'extension, de type MIME et de taille sont appliquées.
- La CSP autorise les ressources Bootstrap servies par jsDelivr. Si vous changez de fournisseur CDN, mettez à jour la politique dans `includes/config.php`.

## Fonctionnalités principales

- Consultation et recherche d'entreprises, pages de catégories et fiches détaillées.
- Inscription et espace utilisateur pour soumettre et suivre des entreprises.
- Tableau de bord administrateur pour gérer les entreprises et catégories.
- Statuts de soumission : en attente, actif et inactif.

## Limites connues

- `SITE_URL` est défini dans `includes/config.php` et doit être adapté manuellement lors d'un déploiement.
- Certaines pages utilisent Bootstrap/Bootstrap Icons depuis un CDN ; leur chargement dépend donc de l'accès à jsDelivr.
- Le fichier `install.sql` contient des données de démonstration ; vérifiez-les et remplacez-les avant une mise en production.
