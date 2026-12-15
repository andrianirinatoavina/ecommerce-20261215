<?php
function liste_categories(): array { return db()->query('SELECT * FROM categorie ORDER BY id')->fetchAll(); }
function categorie_par_id(int $id): ?array { $s=db()->prepare('SELECT * FROM categorie WHERE id=?'); $s->execute([$id]); return $s->fetch() ?: null; }
function enregistrer_categorie(string $nom, ?int $id=null): void {
 if ($id) { $s=db()->prepare('UPDATE categorie SET nom=? WHERE id=?'); $s->execute([$nom,$id]); }
 else { $s=db()->prepare('INSERT INTO categorie(nom) VALUES (?)'); $s->execute([$nom]); }
}
function supprimer_categorie(int $id): bool {
 $s=db()->prepare('SELECT COUNT(*) FROM produit WHERE categorie_id=?'); $s->execute([$id]);
 if ((int)$s->fetchColumn()>0) return false;
 $s=db()->prepare('DELETE FROM categorie WHERE id=?'); $s->execute([$id]); return $s->rowCount()>0;
}
