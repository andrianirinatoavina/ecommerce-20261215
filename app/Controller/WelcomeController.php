<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\WelcomeModel;
use flight\Engine;

class WelcomeController
{
    /** @var Engine */
    private $app;

    /** @var WelcomeModel */
    private $welcomeModel;

    public function __construct(Engine $app, WelcomeModel $welcomeModel)
    {
        $this->app = $app;
        $this->welcomeModel = $welcomeModel;
    }

    public function index(): void
    {
        $this->app->render('welcome', $this->welcomeModel->getPageData());
    }
}
