# Projet MVC FlightPHP

![Modèle MVC](https://img.shields.io/badge/Mod%C3%A8le-MVC-4B5563)
![PHP 7.4+](https://img.shields.io/badge/PHP-7.4%2B-777BB4?logo=php&logoColor=white)
![FlightPHP 3](https://img.shields.io/badge/FlightPHP-3-1E90FF)
![Vues PHP natives](https://img.shields.io/badge/Vues-PHP%20natives-8892BF)
![Licence MIT](https://img.shields.io/badge/Licence-MIT-green)

Application minimale construite avec FlightPHP, une structure MVC simple et
des vues PHP natives. La page d'accueil affiche « Welcome on Flight ».

## Lancer en local

```bash
composer install
cp .env.example .env
composer start
```

Ouvrez [http://localhost:8000](http://localhost:8000). Pour désactiver Tracy
sur le serveur PHP local, définissez `APP_DEBUG=false` dans `.env`.

## Installer le modèle avec le paquet Debian

Téléchargez le paquet
[`flight-init_1.0.0_all.deb`](https://github.com/NMavana/flight_template/releases/download/v1.0.0/flight-init_1.0.0_all.deb),
puis installez-le :

```bash
sudo apt install ./flight-init_1.0.0_all.deb
flight-init
```

La commande demande un nom de projet et crée un dossier portant ce nom dans le
répertoire courant. Elle refuse les noms invalides et ne remplace jamais un
dossier existant. Dans le nouveau dossier, lancez `composer install` pour
installer les dépendances.

## Structure du projet

```text
app/
├── Controller/WelcomeController.php
├── Model/WelcomeModel.php
├── views/welcome.php
├── Middleware/SecurityHeadersMiddleware.php
├── config/
│   ├── bootstrap.php
│   └── routes.php
├── Utils/       # Vide pour le moment
├── commands/    # Vide pour le moment
├── cache/       # Vide pour le moment
└── log/         # Vide pour le moment
public/
└── index.php
```

Le parcours d'une requête est le suivant :
`public/index.php` → `app/config/bootstrap.php` →
`app/config/routes.php` → `WelcomeController` → `WelcomeModel` → vue PHP.

FlightPHP gère le routage HTTP et affiche les modèles `.php` de `app/views`.
Dans les vues, échappez les valeurs dynamiques avec
`htmlspecialchars($valeur, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')`.

Tracy et ses pages de diagnostic sont activés uniquement avec le serveur de
développement PHP lancé par `composer start`. Les extensions Flight ajoutent
les panneaux Flight, Requête, Réponse, Base de données et Session. Le panneau
Base de données reste vide tant qu'aucune connexion avec capture des requêtes
n'est configurée. Le panneau Twig optionnel n'est pas installé : l'application
utilise des vues PHP.

## Configuration manuelle : base de données et ressources Web

La connexion à une base de données n'est pas préconfigurée. Les étapes ci-dessous
décrivent les fichiers à créer ou à modifier pour ajouter SQLite, PostgreSQL ou
MySQL. Elles ne configurent pas la base automatiquement.

### 1. Paramètres de connexion

Ajoutez les paramètres locaux dans `.env` et leurs noms, sans secrets, dans
`.env.example`. Ne versionnez jamais `.env` ni les mots de passe.

```dotenv
# SQLite
DB_DRIVER=sqlite
DB_PATH=database.sqlite

# PostgreSQL : utilisez ce bloc à la place du bloc SQLite
# DB_DRIVER=pgsql
# DB_HOST=127.0.0.1
# DB_PORT=5432
# DB_NAME=app
# DB_USER=app
# DB_PASSWORD=

# MySQL : utilisez ce bloc à la place du bloc SQLite
# DB_DRIVER=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_NAME=app
# DB_USER=app
# DB_PASSWORD=
```

Le bootstrap actuel lit seulement `APP_DEBUG` dans `.env`. Pour employer ces
paramètres, il faut aussi étendre le chargement des variables dans
`app/config/bootstrap.php`, ou fournir `DB_*` directement dans l'environnement
du serveur.

### 2. Dépendances PDO

Vérifiez que PHP possède PDO et le pilote correspondant à la base : `pdo_sqlite`,
`pdo_pgsql` ou `pdo_mysql`. Pour rendre cette exigence vérifiable par Composer,
ajoutez `ext-pdo` et le pilote choisi dans la section `require` de `composer.json`.
Par exemple, pour SQLite :

```json
{
    "require": {
        "php": "^7.4 || ^8.0",
        "ext-json": "*",
        "ext-pdo": "*",
        "ext-pdo_sqlite": "*",
        "flightphp/core": "^3.18"
    }
}
```

Pour PostgreSQL, remplacez `ext-pdo_sqlite` par `ext-pdo_pgsql`; pour MySQL,
utilisez `ext-pdo_mysql`. Gardez les autres dépendances déjà présentes dans
`composer.json`. Après avoir modifié ce fichier, exécutez `composer update`.

### 3. Fabrique de connexion

Créez `app/Utils/DatabaseFactory.php`. Cette fabrique reçoit les paramètres,
construit le DSN correspondant et retourne une connexion PDO. Exemple compatible
avec PHP 7.4 et les versions ultérieures :

```php
<?php

declare(strict_types=1);

namespace App\Utils;

use InvalidArgumentException;
use PDO;

final class DatabaseFactory
{
    /**
     * @param array<string,string> $config
     */
    public static function create(array $config): PDO
    {
        $driver = strtolower($config['driver'] ?? 'sqlite');

        switch ($driver) {
            case 'sqlite':
                $path = $config['path']
                    ?? dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'database.sqlite';
                $dsn = 'sqlite:' . $path;
                break;

            case 'pgsql':
                $host = $config['host'] ?? '127.0.0.1';
                $port = $config['port'] ?? '5432';
                if ($port === '') {
                    $port = '5432';
                }
                $name = $config['name'] ?? '';
                $dsn = "pgsql:host={$host};port={$port};dbname={$name}";
                break;

            case 'mysql':
                $host = $config['host'] ?? '127.0.0.1';
                $port = $config['port'] ?? '3306';
                if ($port === '') {
                    $port = '3306';
                }
                $name = $config['name'] ?? '';
                $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";
                break;

            default:
                throw new InvalidArgumentException('Pilote de base non pris en charge.');
        }

        $user = $config['user'] ?? null;
        $password = $config['password'] ?? null;

        return new PDO($dsn, $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
}
```

Exemples de DSN obtenus :

```text
SQLite     : sqlite:/chemin/vers/database.sqlite
PostgreSQL : pgsql:host=127.0.0.1;port=5432;dbname=app
MySQL      : mysql:host=127.0.0.1;port=3306;dbname=app;charset=utf8mb4
```

### 4. Enregistrement de PDO dans Flight

Dans `app/config/bootstrap.php`, après `$app = Flight::app();` et avant le
chargement des routes, récupérez les paramètres et enregistrez la connexion.
Cet exemple suppose que les variables `.env` ont déjà été chargées dans
l'environnement du processus :

```php
use App\Utils\DatabaseFactory;

$databaseConfig = [
    'driver' => getenv('DB_DRIVER') ?: 'sqlite',
    'path' => getenv('DB_PATH')
        ?: dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'database.sqlite',
    'host' => getenv('DB_HOST') ?: '127.0.0.1',
    'port' => getenv('DB_PORT') ?: '',
    'name' => getenv('DB_NAME') ?: '',
    'user' => getenv('DB_USER') ?: '',
    'password' => getenv('DB_PASSWORD') ?: '',
];

$pdo = DatabaseFactory::create($databaseConfig);
$app->set('db', $pdo);

$router = $app->router();
require __DIR__ . '/routes.php';
```

Si l'application n'a pas chargé `.env` dans l'environnement, `getenv()` ne
verra pas les valeurs qui y sont écrites : ajoutez le chargement des clés `DB_*`
ou configurez-les dans le serveur.

### 5. Modèle, contrôleur et route

Créez un modèle, par exemple `app/Model/UserModel.php`. Le modèle reçoit PDO et
utilise des requêtes préparées pour toutes les valeurs fournies par une requête :

```php
<?php

declare(strict_types=1);

namespace App\Model;

use PDO;

class UserModel
{
    /** @var PDO */
    private $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * @return array<string,mixed>|null
     */
    public function findById(int $id): ?array
    {
        $statement = $this->db->prepare(
            'SELECT id, name FROM users WHERE id = :id'
        );
        $statement->execute(['id' => $id]);
        $user = $statement->fetch();

        return $user === false ? null : $user;
    }
}
```

Dans le contrôleur, appelez le modèle et transmettez les données à une vue; ne
placez pas de SQL dans le contrôleur ou la vue. Dans
`app/config/routes.php`, créez le modèle avec la connexion Flight et associez le
contrôleur à une route. Par exemple :

```php
use App\Controller\UserController;
use App\Model\UserModel;
use PDO;

/** @var PDO $pdo */
$pdo = $app->get('db');
$userController = new UserController($app, new UserModel($pdo));
$router->get('/users/@id:[0-9]+', [$userController, 'show']);
```

Le contrôleur `UserController` doit accepter `flight\Engine` et `UserModel` dans
son constructeur. Sa méthode `show($id)` convertit l'identifiant en entier,
appelle `findById()` et affiche une vue avec `$app->render()`. Créez également
la table `users` dans votre base avant d'appeler cette route. Pour gérer les
changements de schéma, créez un dossier `migrations/` à la racine; ce projet ne
fournit actuellement ni migrations ni commande pour les appliquer.

Exemple de contrôleur `app/Controller/UserController.php` :

```php
<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\UserModel;
use flight\Engine;

class UserController
{
    /** @var Engine */
    private $app;

    /** @var UserModel */
    private $users;

    public function __construct(Engine $app, UserModel $users)
    {
        $this->app = $app;
        $this->users = $users;
    }

    /**
     * @param string|int $id
     */
    public function show($id): void
    {
        $user = $this->users->findById((int) $id);
        if ($user === null) {
            $this->app->halt(404, 'Utilisateur introuvable');
            return;
        }

        $this->app->render('users/show', ['user' => $user]);
    }
}
```

Créez aussi `app/views/users/show.php` et échappez les valeurs affichées :

```php
<h1><?= htmlspecialchars((string) $user['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></h1>
```

### Feuilles de style, JavaScript et Bootstrap

- Placez les feuilles de style de l'application dans `public/assets/css/`.
- Placez les scripts JavaScript dans `public/assets/js/`.
- Placez les fichiers Bootstrap téléchargés dans
  `public/assets/vendor/bootstrap/`.
- Référencez ces fichiers dans la vue PHP concernée, par exemple
  `app/views/welcome.php` :

  ```html
  <link rel="stylesheet" href="/assets/css/app.css">
  <link rel="stylesheet" href="/assets/vendor/bootstrap/css/bootstrap.min.css">
  <script src="/assets/js/app.js" defer></script>
  <script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js" defer></script>
  ```

Les fichiers de `public/` sont servis directement. Les fichiers statiques locaux
sont autorisés par la politique CSP actuelle (`'self'`). Si vous utilisez un
CDN, autorisez explicitement son origine dans
`app/Middleware/SecurityHeadersMiddleware.php`; n'utilisez pas de wildcard.
Les vues restent dans `app/views/` et utilisent PHP natif, pas Twig.

## Commandes

| Commande | Utilité |
|---------|---------|
| `composer start` | Lance le serveur PHP local sur le port 8000 |
| `composer analyse` | Lance PHPStan |
| `composer check` | Lance PHPStan |
