<?php

declare(strict_types=1);

namespace App\Middleware;

use flight\Engine;

class SecurityHeadersMiddleware
{
    /** @var Engine */
    private $app;

    /**
     * @param Engine $app
     */
    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    /**
     * @param array<string,mixed> $params
     */
    public function before(array $params): void
    {
        $nonce = (string) $this->app->get('csp_nonce');
        $debugMode = (bool) $this->app->get('app.debug');

        $scriptPolicy = $debugMode
            ? "script-src 'self' 'unsafe-inline'; "
            : "script-src 'self' 'nonce-{$nonce}' 'strict-dynamic'; ";
        $stylePolicy = $debugMode
            ? "style-src 'self' 'unsafe-inline'; "
            : "style-src 'self' 'nonce-{$nonce}'; ";
        $csp = "default-src 'self'; "
            . $scriptPolicy
            . $stylePolicy
            . "img-src 'self' data:;";

        $response = $this->app->response();
        $response->header('X-Frame-Options', 'SAMEORIGIN');
        $response->header('Content-Security-Policy', $csp);
        $response->header('X-XSS-Protection', '1; mode=block');
        $response->header('X-Content-Type-Options', 'nosniff');
        $response->header('Referrer-Policy', 'no-referrer-when-downgrade');
        $response->header(
            'Strict-Transport-Security',
            'max-age=31536000; includeSubDomains; preload'
        );
        $response->header('Permissions-Policy', 'geolocation=()');
    }
}
