# Gestion du personnel (PHP / MySQL)

## Installation
1. Copier le dossier dans `htdocs` (XAMPP) ou `www` (WAMP).
2. Importer le fichier `base.sql` dans phpMyAdmin.
3. Vérifier les paramètres dans `connexion.php` (par défaut : root, sans mot de passe).
4. Ouvrir `http://localhost/Dev/index.php`.

## Fichiers
- `index.php` : page principale (inclusion des pages)
- `header.php`, `menu.php`, `footer.php` : parties communes
- `pages/` : contenu des 4 menus + page modifier
- `fonctions.php` : majuscule, tri alphabétique, total des contributions
- `ajouter.php`, `mettre_a_jour.php`, `supprimer.php` : traitements
