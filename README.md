# Site web institutionnel ARAILD

Site web complet pour **ARAILD** (Action pour la Recherche et l'Appui aux Initiatives Locales de Développement), incluant un site public (HTML5 / CSS3 / JS / PHP 8) et un back-office d'administration sécurisé (PHP 8 + MySQL, PDO).

Le contenu rédactionnel provient intégralement de la fiche de présentation officielle de ARAILD (`includes/content.php`).

## Stack technique

- PHP 8+ (procédural, architecture MVC légère : `config/`, `includes/`, `admin/`, `api/`)
- MySQL 5.7+ / MariaDB 10.3+ (PDO, requêtes préparées)
- HTML5, CSS3 (variables CSS, sans framework), JavaScript ES6 natif
- [PHPMailer](https://github.com/PHPMailer/PHPMailer) (formulaires par e-mail, vendorisé dans `vendor/`)
- [PhpSpreadsheet](https://github.com/PHPOffice/PhpSpreadsheet) (export Excel des volontaires)
- [Quill.js](https://quilljs.com) (éditeur WYSIWYG des articles, chargé en CDN)
- FontAwesome 6, Google Fonts (Poppins / Inter)

## Arborescence

```
/assets/css, /assets/js, /assets/images   Ressources statiques
/includes                                  Includes PHP partagés (db, auth, csrf, mailer, header/footer, contenu)
/config                                    Configuration (base de données, constantes du site)
/admin                                     Back-office administrateur
/api                                       Points d'entrée (newsletter, don, téléchargement de documents)
/database                                  Script SQL (schema.sql)
/uploads/pdf, /uploads/photos, /uploads/cv Fichiers déposés via le back-office (exécution PHP désactivée)
index.php, a-propos.php, ...               Pages publiques
```

## Installation locale

1. Copier `config/database.php` et renseigner vos identifiants MySQL locaux.
2. Créer la base et importer le script : `mysql -u root -p < database/schema.sql`
3. Servir le dossier avec PHP : `php -S localhost:8000`
4. Le dossier `vendor/` (PHPMailer, PhpSpreadsheet) est déjà fourni — aucune commande Composer n'est nécessaire pour démarrer.

## Déploiement sur LWS (hébergement mutualisé)

1. **Base de données** : dans l'espace client LWS, créer une base MySQL et un utilisateur associé.
2. Importer `database/schema.sql` via phpMyAdmin (fourni par LWS).
3. Modifier `config/database.php` avec les identifiants fournis par LWS (hôte, nom de base, utilisateur, mot de passe).
4. Modifier `config/config.php` :
   - `SITE_URL` → votre nom de domaine définitif (`https://www.araild.com`)
   - `MAIL_HOST`, `MAIL_USERNAME`, `MAIL_PASSWORD` → identifiants SMTP LWS (ou autre fournisseur)
5. Transférer l'intégralité du projet via FTP/SFTP à la racine du domaine (ou dans un sous-dossier `www/`).
6. Vérifier que les dossiers `uploads/pdf`, `uploads/photos`, `uploads/cv` sont accessibles en écriture (`chmod 755` ou `775` selon la configuration LWS).
7. Se connecter au back-office (`/admin/login.php`) avec le compte administrateur par défaut, puis **changer immédiatement le mot de passe** (Gestion des utilisateurs).
8. Configurer vos moyens de paiement dans `includes/payments.php` (voir ci-dessous).
9. Vérifier `robots.txt` et `sitemap.xml` (généré dynamiquement par `sitemap.php`), puis soumettre le sitemap à Google Search Console.

### Compte administrateur par défaut

- URL : `/admin/login.php`
- Identifiant : `admin`
- Mot de passe : `Araild@2026`

⚠️ **À changer dès la première connexion.**

## Paiements en ligne (page « Faire un don »)

La page `/faire-un-don.php` propose Orange Money, MTN Mobile Money, carte bancaire et PayPal. Chaque prestataire correspond à une fonction dans `includes/payments.php` (`init_orange_money_payment`, `init_mtn_momo_payment`, `init_card_payment`, `init_paypal_payment`). Ces fonctions sont des points d'intégration prêts à l'emploi : il suffit d'y appeler l'API réelle du prestataire choisi (identifiants marchands à stocker en configuration, jamais en clair dans le dépôt).

## Sécurité

- Mots de passe administrateurs hachés (`password_hash` / `password_verify`)
- Sessions sécurisées (cookies `HttpOnly`, régénération d'ID à la connexion)
- Protection CSRF sur tous les formulaires (jeton en session, vérifié côté serveur)
- Requêtes préparées PDO partout (aucune concaténation SQL)
- Upload de fichiers : extensions et taille contrôlées, noms de fichiers regénérés aléatoirement, exécution PHP désactivée dans `/uploads`
- En-têtes de sécurité (`X-Frame-Options`, `X-Content-Type-Options`, etc.) via `.htaccess`

## SEO & accessibilité

- URLs, balises `<title>`/meta description par page, Open Graph, Schema.org (`NGO`)
- `sitemap.xml` dynamique, `robots.txt`
- Images en chargement différé (`loading="lazy"`), compression/cache via `.htaccess`
- Navigation clavier (focus visible, menus accessibles au clavier), lien d'évitement, attributs ARIA sur la navigation

## Notes sur les visuels

Les images (bannières, illustrations de programmes, logos partenaires) sont des visuels de substitution générés localement (dégradés aux couleurs de la charte). Remplacez-les par vos photographies réelles via le back-office (articles, galerie, partenaires) ou directement dans `assets/images/`.
