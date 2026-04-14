<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AddSecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $nonce = rtrim(strtr(base64_encode(random_bytes(18)), '+/', '-_'), '=');
        view()->share('cspNonce', $nonce);

        $response = $next($request);

        $scriptSrc = $request->is('admin') || $request->is('admin/*')
            ? "script-src 'self' 'unsafe-inline' https://code.jquery.com https://cdn.jsdelivr.net https://unpkg.com https://cdn.tailwindcss.com https://cdn.ckeditor.com https://maps.googleapis.com https://maps.gstatic.com"
            : "script-src 'self' 'nonce-{$nonce}' https://code.jquery.com https://cdn.jsdelivr.net https://unpkg.com https://cdn.tailwindcss.com https://cdn.ckeditor.com https://maps.googleapis.com https://maps.gstatic.com";

        $cspDirectives = [
            "default-src 'self'",
            "base-uri 'self'",
            "object-src 'none'",
            "frame-ancestors 'self'",
            "form-action 'self'",
            "img-src 'self' data: blob: https:",
            "font-src 'self' https://fonts.gstatic.com https://cdn.jsdelivr.net data:",
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdn.jsdelivr.net https://unpkg.com https://cdn.ckeditor.com",
            $scriptSrc,
            "connect-src 'self' https: wss:",
            "frame-src 'self' https://www.facebook.com https://maps.google.com https://www.google.com https://player.vimeo.com",
            "media-src 'self' https:",
            "upgrade-insecure-requests",
            "block-all-mixed-content",
        ];

        $csp = implode('; ', $cspDirectives);

        $response->headers->set('Content-Security-Policy', $csp);
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');
        $response->headers->set('Origin-Agent-Cluster', '?1');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(self), browsing-topics=()');

        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=63072000; includeSubDomains; preload');
        }

        return $response;
    }
}
