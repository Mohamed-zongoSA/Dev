# Gestion du personnel (PHP / MySQL)

## Installation
1. Copier le dossier dans `htdocs` (XAMPP) ou `www` (WAMP).
2. Démarrer Apache et MySQL.
3. Vérifier les paramètres dans `connexion.php` (par défaut : root, sans mot de passe).
4. Ouvrir `http://localhost/Dev/index.php`.

La base `entreprise` et la table `personnel` sont créées automatiquement
par la fonction `creerBase()` (fichier `creer_base.php`) au premier chargement,
avec 10 lignes d'exemple.

## Fichiers
- `index.php` : page principale (inclusion des pages)
- `header.php`, `menu.php`, `footer.php` : parties communes
- `pages/` : contenu des 4 menus + page modifier
- `connexion.php` : connexion à MySQL
- `creer_base.php` : création de la base, de la table et des données
- `fonctions.php` : majuscule, tri alphabétique, total des contributions
- `ajouter.php`, `mettre_a_jour.php`, `supprimer.php` : traitements
