<?php
function db(): PDO { return Flight::db(); }
function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function image_url(?string $file): string {
    if (!$file) return '/assets/images/logo.png';
    $upload = __DIR__ . '/../../public/uploads/' . basename($file);
    return is_file($upload) ? '/uploads/' . rawurlencode(basename($file)) : '/assets/images/' . rawurlencode(basename($file));
}
function redirect_to(string $url): void { Flight::redirect($url); }
function flash(string $type, string $message): void { $_SESSION['flash'] = ['type'=>$type,'message'=>$message]; }
function take_flash(): ?array { $f=$_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f; }
function page(string $view, array $data = [], string $title = 'Hexashop'): void {
    $cats = liste_categories();
    Flight::render('partials/header', ['categories'=>$cats], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($view, $data, 'contenu');
    Flight::render('layout', ['titre'=>$title, 'flash'=>take_flash()]);
}
