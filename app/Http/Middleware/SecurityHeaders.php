<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    private const CSP = "default-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; form-action 'self'; frame-ancestors 'none'; base-uri 'self'";

    public function handle(Request $r, Closure $next): Response
    {
        $devServer = $this->viteDevServer();
        $nonce = $devServer !== null ? Vite::useCspNonce() : null;

        $res = $next($r);
        $res->headers->add([
            'X-Frame-Options' => 'DENY', 'X-Content-Type-Options' => 'nosniff',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Permissions-Policy' => 'camera=(), microphone=(), geolocation=()',
            'Content-Security-Policy' => $devServer !== null ? $this->devPolicy($devServer, $nonce) : self::CSP,
            'Cache-Control' => 'no-store, private',
        ]);
        if ($r->secure()) {
            $res->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $res;
    }

    /**
     * Origin of the running Vite dev server (`npm run dev`), or null in production builds.
     */
    private function viteDevServer(): ?string
    {
        if (app()->isProduction() || ! Vite::isRunningHot()) {
            return null;
        }

        return rtrim(trim((string) file_get_contents(Vite::hotFile())), '/');
    }

    /**
     * Same policy as production, plus the dev server origin and a nonce for the React refresh preamble.
     */
    private function devPolicy(string $origin, string $nonce): string
    {
        $socket = preg_replace('/^http/', 'ws', $origin);

        return "default-src 'self'; script-src 'self' 'nonce-{$nonce}' {$origin}; style-src 'self' 'unsafe-inline' {$origin}; "
            ."img-src 'self' data: {$origin}; font-src 'self' {$origin}; connect-src 'self' {$origin} {$socket}; "
            ."form-action 'self'; frame-ancestors 'none'; base-uri 'self'";
    }
}
