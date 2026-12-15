<?php
function recevoir_photos(string $field='photos'): array {
 $files=$_FILES[$field] ?? null; if (!$files || !isset($files['name'])) return [];
 $result=[]; $dir=__DIR__.'/../../public/uploads/';
 $allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
 foreach($files['name'] as $i=>$name) {
  if (($files['error'][$i] ?? UPLOAD_ERR_NO_FILE)===UPLOAD_ERR_NO_FILE) continue;
  if ($files['error'][$i]!==UPLOAD_ERR_OK) throw new RuntimeException('Erreur lors de l’envoi d’une photo.');
  if ($files['size'][$i] > 5*1024*1024) throw new RuntimeException('Chaque photo doit faire 5 Mo maximum.');
  $tmp=$files['tmp_name'][$i]; $mime=(new finfo(FILEINFO_MIME_TYPE))->file($tmp);
  if (!isset($allowed[$mime])) throw new RuntimeException('Format de photo non accepté (JPEG, PNG ou WEBP).');
  $filename=bin2hex(random_bytes(12)).'.'.$allowed[$mime];
  if (!move_uploaded_file($tmp,$dir.$filename)) throw new RuntimeException('Impossible d’enregistrer une photo.');
  $result[]=$filename;
 }
 return $result;
}
