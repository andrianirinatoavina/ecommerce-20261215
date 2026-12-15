<?php

declare(strict_types=1);

namespace App\Model;

class WelcomeModel
{
    /**
     * @return array{title: string, message: string}
     */
    public function getPageData(): array
    {
        return [
            'title' => 'Welcome on Flight',
            'message' => 'Your FlightPHP application is ready.',
        ];
    }
}
