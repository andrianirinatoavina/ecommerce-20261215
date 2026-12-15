## Journalisation des tâches

# Journal de travail

| Personne | Date | Heure de début | Heure de fin | Tâche |
| --- | --- | --- | --- | --- |
| Toavina | 15/12/26 | 16:06 | 16:09 | A0.1 : copier `assets/` dans `public/assets/` |
| Dylan | 15/12/26 | 16:10 | 16:11 | B0.1 : créer `sql/schema.sql` (3 tables et données de test) |
| Toavina | 15/12/26 | 16:15 | 16:23 | A0.2 : créer `layout.php`, `header.php`, `footer.php` (chemins `/assets/...`) |
| Dylan | 15/12/26 | 16:15 | 16:23 | B0.2 : copier les images du seed dans `public/uploads/` et créer `.gitignore` |
| Toavina | 15/12/26 | 16:18 | 16:24 | A0.3 : créer `app/Utils/Vue.php` (`Vue::page()`) |
| Dylan | 15/12/26 | 16:19 | 16:25 | B0.3 : créer `Database.php` et `Flash.php` |
| Toavina | 15/12/26 | 16:20 | 16:25 | A0.4 : adapter la CSP (Google Fonts) et le nonce du script inline |
| Dylan | 15/12/26 | 16:22 | 16:26 | B0.4 : créer `AdminVue.php` et `admin/layout.php` |
| Toavina | 15/12/26 | 16:25 | 16:28 | A0.5 : modifier `routes.php` et créer les fichiers de routes vides |
| Dylan | 15/12/26 | 16:25 | 16:28 | B0.5 : créer `public/assets/js/admin.js` (confirmation de suppression) |
| Les deux | 15/12/26 | 16:30 | 16:31 | Fusion dans `main` : après le socle (A0 + B0) |
| Toavina | 15/12/26 | 16:30 | 16:33 | A1 : `CategorieModel` et menu du header en boucle |
| Dylan | 15/12/26 | 16:30 | 16:34 | B4.1 : `ProduitAdminModel`, `PhotoProduitModel`, `Upload.php` |
| Toavina | 15/12/26 | 16:30 | 16:36 | A2 : `ProduitModel::listerParCategorie`, `CatalogueController`, `AccueilController`, vues `accueil.php` et `produits.php` |
| Dylan | 15/12/26 | 16:33 | 16:37 | B4.2 : `AdminProduitController`, vues `liste.php` et `formulaire.php` (ajout et liste) |
| Toavina | 15/12/26 | 16:37 | 16:39 | A3 : fiche produit (`trouverParId`, `listerPhotos`, vue `fiche.php`, `notFound`) |
| Dylan | 15/12/26 | 16:37 | 16:39 | B5 : modification d'un produit (même formulaire prérempli) |
| Les deux | 15/12/26 | 16:38 | 16:40 | Fusion dans `main` : après A3 et B5 |
| Toavina | 15/12/26 | 16:39 | 16:43 | A7a.1 : `CategorieAdminModel` et `AdminCategorieController` |
| Dylan | 15/12/26 | 16:40 | 16:45 | B6.1 : suppression en POST avec confirmation |
| Toavina | 15/12/26 | 16:41 | 16:47 | A7a.2 : vues admin catégories et blocage si la catégorie contient des produits |
| Dylan | 15/12/26 | 16:44 | 16:48 | B6.2 : photos multiples (`photos[]`) et suppression des fichiers |
| Dylan | 15/12/26 | 16:44 | 16:49 | B7b : validations produit (`Validateur.php`, messages d'erreur, valeurs conservées) |
| Les deux | 15/12/26 | 16:44 | 16:50 | Tests croisés, `shop.db` final, fusion finale |
|  |  |  |  |  |
|  |  |  |  |  |
|  |  |  |  |  |
