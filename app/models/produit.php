<?php
function produits_par_categorie(int $id): array {
 $s=db()->prepare('SELECT p.*, c.nom AS categorie_nom FROM produit p JOIN categorie c ON c.id=p.categorie_id WHERE p.categorie_id=? ORDER BY p.id DESC'); $s->execute([$id]); return $s->fetchAll();
}
function tous_les_produits(): array { return db()->query('SELECT p.*,c.nom AS categorie_nom FROM produit p JOIN categorie c ON c.id=p.categorie_id ORDER BY p.id DESC')->fetchAll(); }
function fiche_produit(int $id): ?array {
 $s=db()->prepare('SELECT p.*,c.nom AS categorie_nom FROM produit p JOIN categorie c ON c.id=p.categorie_id WHERE p.id=?'); $s->execute([$id]); $p=$s->fetch();
 if (!$p) return null;
 $q=db()->prepare('SELECT fichier FROM photo_produit WHERE produit_id=? ORDER BY id'); $q->execute([$id]); $p['photos']=array_column($q->fetchAll(),'fichier');
 if (!$p['photos'] && $p['photo']) $p['photos']=[$p['photo']];
 return $p;
}
function photos_produit(int $id): array { $s=db()->prepare('SELECT * FROM photo_produit WHERE produit_id=? ORDER BY id'); $s->execute([$id]); return $s->fetchAll(); }
function creer_produit(array $d, array $photos): int {
 $s=db()->prepare('INSERT INTO produit(nom,prix,description,note,photo,categorie_id) VALUES(?,?,?,?,?,?)');
 $s->execute([$d['nom'],$d['prix'],$d['description'],$d['note'],$photos[0],$d['categorie_id']]); $id=(int)db()->lastInsertId();
 $q=db()->prepare('INSERT INTO photo_produit(produit_id,fichier) VALUES(?,?)'); foreach($photos as $f) $q->execute([$id,$f]); return $id;
}
function modifier_produit(int $id, array $d, array $newPhotos): void {
 $old=photos_produit($id); $all=array_column($old,'fichier');
 $all=array_values(array_diff($all,$d['remove_photos'] ?? [])); $all=array_merge($all,$newPhotos);
 $s=db()->prepare('UPDATE produit SET nom=?,prix=?,description=?,note=?,photo=?,categorie_id=? WHERE id=?');
 $s->execute([$d['nom'],$d['prix'],$d['description'],$d['note'],$all[0] ?? '',$d['categorie_id'],$id]);
 foreach(($d['remove_photos'] ?? []) as $f) { $q=db()->prepare('DELETE FROM photo_produit WHERE produit_id=? AND fichier=?'); $q->execute([$id,$f]); }
 $q=db()->prepare('INSERT INTO photo_produit(produit_id,fichier) VALUES(?,?)'); foreach($newPhotos as $f) $q->execute([$id,$f]);
 foreach(($d['remove_photos'] ?? []) as $f) supprimer_fichier_upload($f);
}
function supprimer_fichier_upload(string $file): void { $p=__DIR__.'/../../public/uploads/'.basename($file); if(is_file($p)) @unlink($p); }
function supprimer_produit(int $id): void {
 $photos=photos_produit($id); $s=db()->prepare('DELETE FROM produit WHERE id=?'); $s->execute([$id]);
 foreach($photos as $p) supprimer_fichier_upload($p['fichier']);
}
