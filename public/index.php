<?php
session_start();
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/models/db.php';
require __DIR__ . '/../app/models/categorie.php';
require __DIR__ . '/../app/models/produit.php';
require __DIR__ . '/../app/models/upload.php';
Flight::set('flight.views.path', __DIR__ . '/../app/views');
Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function($pdo) {
 $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
 $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
 $pdo->exec('PRAGMA foreign_keys = ON');
});

Flight::route('/', function(){
 $cats=liste_categories(); $featured=[]; foreach($cats as $c) { $items=produits_par_categorie((int)$c['id']); $featured[$c['id']]=array_slice($items,0,3); }
 page('home',['categories'=>$cats,'featured'=>$featured],'Accueil');
});
Flight::route('/categorie/@id:[0-9]+', function($id){
 $cat=categorie_par_id((int)$id); if(!$cat){Flight::notFound();return;}
 page('produits',['categorie'=>$cat,'produits'=>produits_par_categorie((int)$id)],$cat['nom']);
});
Flight::route('/produit/@id:[0-9]+', function($id){
 $produit=fiche_produit((int)$id); if(!$produit){Flight::notFound();return;}
 page('fiche',['produit'=>$produit],$produit['nom']);
});
Flight::route('/admin',function(){ page('admin/dashboard',['nb_produits'=>count(tous_les_produits()),'nb_categories'=>count(liste_categories())],'Administration'); });
Flight::route('/admin/produits',function(){ page('admin/produits',['produits'=>tous_les_produits()],'Gestion des produits'); });
function produit_form_data(): array {
 $d=Flight::request()->data;
 return ['nom'=>trim((string)$d->nom),'prix'=>trim((string)$d->prix),'description'=>trim((string)$d->description),'note'=>(int)$d->note,'categorie_id'=>(int)$d->categorie_id];
}
function valider_produit(array $d, int $photoCount): array {
 $errors=[];
 if($d['nom']==='') $errors[]='Le nom est obligatoire.';
 if(!is_numeric($d['prix']) || (float)$d['prix']<=0) $errors[]='Le prix doit être numérique et supérieur à 0.';
 if($d['note']<1 || $d['note']>5) $errors[]='La note doit être comprise entre 1 et 5.';
 if(!categorie_par_id($d['categorie_id'])) $errors[]='Veuillez choisir une catégorie valide.';
 if($photoCount<2) $errors[]='Deux photos minimum sont obligatoires pour chaque produit.';
 return $errors;
}
Flight::route('GET /admin/produits/ajout',function(){ page('admin/form-produit',['produit'=>null,'categories'=>liste_categories(),'photos'=>[],'errors'=>[],'values'=>[]],'Ajouter un produit'); });
Flight::route('POST /admin/produits/ajout',function(){
 $d=produit_form_data(); $photos=[];
 try { $photos=recevoir_photos(); $errors=valider_produit($d,count($photos));
  if($errors){ foreach($photos as $f) supprimer_fichier_upload($f); page('admin/form-produit',['produit'=>null,'categories'=>liste_categories(),'photos'=>[],'errors'=>$errors,'values'=>$d],'Ajouter un produit'); return; }
  creer_produit($d,$photos); flash('success','Produit ajouté avec succès.'); redirect_to('/admin/produits');
 } catch(Throwable $e){ foreach($photos as $f) supprimer_fichier_upload($f); page('admin/form-produit',['produit'=>null,'categories'=>liste_categories(),'photos'=>[],'errors'=>[$e->getMessage()],'values'=>$d],'Ajouter un produit'); }
});
Flight::route('GET /admin/produits/@id:[0-9]+/modifier',function($id){
 $p=fiche_produit((int)$id); if(!$p){Flight::notFound();return;} page('admin/form-produit',['produit'=>$p,'categories'=>liste_categories(),'photos'=>photos_produit((int)$id),'errors'=>[],'values'=>$p],'Modifier le produit');
});
Flight::route('POST /admin/produits/@id:[0-9]+/modifier',function($id){
 $p=fiche_produit((int)$id); if(!$p){Flight::notFound();return;} $d=produit_form_data(); $new=[];
 try { $new=recevoir_photos(); $remove=Flight::request()->data->remove_photos ?? []; if(!is_array($remove)) $remove=[$remove];
  $existing=array_column(photos_produit((int)$id),'fichier'); $remove=array_values(array_intersect($existing,$remove));
  $remaining=count($existing)-count($remove)+count($new); $d['remove_photos']=$remove;
  $errors=valider_produit($d,$remaining);
  if($errors){ foreach($new as $f) supprimer_fichier_upload($f); $p=array_merge($p,$d); page('admin/form-produit',['produit'=>$p,'categories'=>liste_categories(),'photos'=>photos_produit((int)$id),'errors'=>$errors,'values'=>$d],'Modifier le produit'); return; }
  modifier_produit((int)$id,$d,$new); flash('success','Produit modifié avec succès.'); redirect_to('/admin/produits');
 } catch(Throwable $e){ foreach($new as $f) supprimer_fichier_upload($f); page('admin/form-produit',['produit'=>$p,'categories'=>liste_categories(),'photos'=>photos_produit((int)$id),'errors'=>[$e->getMessage()],'values'=>$d],'Modifier le produit'); }
});
Flight::route('POST /admin/produits/@id:[0-9]+/supprimer',function($id){ supprimer_produit((int)$id); flash('success','Produit supprimé.'); redirect_to('/admin/produits'); });

Flight::route('/admin/categories',function(){ page('admin/categories',['categories'=>liste_categories()],'Gestion des catégories'); });
Flight::route('GET /admin/categories/ajout',function(){ page('admin/form-categorie',['categorie'=>null,'error'=>null],'Ajouter une catégorie'); });
Flight::route('POST /admin/categories/ajout',function(){ $nom=trim((string)Flight::request()->data->nom); if($nom===''){page('admin/form-categorie',['categorie'=>null,'error'=>'Le nom est obligatoire.'],'Ajouter une catégorie');return;} try{enregistrer_categorie($nom);flash('success','Catégorie ajoutée.');redirect_to('/admin/categories');}catch(Throwable $e){page('admin/form-categorie',['categorie'=>null,'error'=>'Cette catégorie existe déjà.'],'Ajouter une catégorie');} });
Flight::route('GET /admin/categories/@id:[0-9]+/modifier',function($id){$c=categorie_par_id((int)$id);if(!$c){Flight::notFound();return;}page('admin/form-categorie',['categorie'=>$c,'error'=>null],'Modifier une catégorie');});
Flight::route('POST /admin/categories/@id:[0-9]+/modifier',function($id){$c=categorie_par_id((int)$id);if(!$c){Flight::notFound();return;}$nom=trim((string)Flight::request()->data->nom);if($nom===''){page('admin/form-categorie',['categorie'=>array_merge($c,['nom'=>$nom]),'error'=>'Le nom est obligatoire.'],'Modifier une catégorie');return;}try{enregistrer_categorie($nom,(int)$id);flash('success','Catégorie modifiée.');redirect_to('/admin/categories');}catch(Throwable $e){page('admin/form-categorie',['categorie'=>array_merge($c,['nom'=>$nom]),'error'=>'Cette catégorie existe déjà.'],'Modifier une catégorie');}});
Flight::route('POST /admin/categories/@id:[0-9]+/supprimer',function($id){if(!supprimer_categorie((int)$id)){flash('danger','Impossible de supprimer une catégorie qui contient des produits.');}else{flash('success','Catégorie supprimée.');}redirect_to('/admin/categories');});
Flight::map('notFound',function(){http_response_code(404);page('404',[],'Page introuvable');});
Flight::start();
