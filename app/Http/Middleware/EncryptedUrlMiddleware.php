<?php

namespace App\Http\Middleware;

use App\Support\EncryptedUrl;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class EncryptedUrlMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $uri = (string) $request->server->get('REQUEST_URI', '/');

        $incomingPath = parse_url($uri, PHP_URL_PATH) ?: '/';
        $token = trim($incomingPath, '/');

        $service = app(EncryptedUrl::class);

        $isToken = ! str_contains($token, '/')
            && strlen($token) > 300
            && preg_match('/\A[A-Za-z0-9_-]+\z/', $token) === 1;

        if ($isToken) {
            try {
                $payload = $service->decrypt($token);
            } catch (Throwable $exception) {
                abort(404);
            }

            $externalQuery = $request->query->all();

            if ($externalQuery !== []) {
                $mergedQuery = array_replace(
                    $payload['query'],
                    $externalQuery
                );

                $newToken = $service->encrypt(
                    $payload['path'],
                    $mergedQuery
                );

                return redirect('/' . $newToken);
            }

            $path = parse_url($payload['path'], PHP_URL_PATH) ?: '/';
            $query = $payload['query'];
            $queryString = http_build_query($query);

            $rewrittenUri = $path
                . ($queryString !== '' ? '?' . $queryString : '');

            $request->attributes->set('encrypted_url', true);
            $request->query->replace($query);

            $request->server->set('REQUEST_URI', $rewrittenUri);
            $request->server->set('QUERY_STRING', $queryString);
            $request->server->set('PATH_INFO', $path);
            $request->server->set('ORIG_PATH_INFO', $path);
        }

        $response = $next($request);

        if (
            app()->environment('testing')
            || $isToken
            || $request->ajax()
            || $request->expectsJson()
            || ! $response->isSuccessful()
        ) {
            return $response;
        }

        $route = Route::current();

        if (! $route) {
            return $response;
        }

        $routeUri = ltrim($route->uri(), '/');

        if (
            $routeUri === 'up'
            || str_starts_with($routeUri, 'storage/')
        ) {
            return $response;
        }

        foreach ($route->gatherMiddleware() as $middleware) {
            if (
                $middleware === 'signed'
                || str_starts_with($middleware, 'signed:')
            ) {
                return $response;
            }
        }

        $contentType = $response->headers->get('Content-Type', '');

        if (! str_contains(strtolower($contentType), 'text/html')) {
            return $response;
        }

        $path = parse_url(
            $request->getRequestUri(),
            PHP_URL_PATH
        ) ?: '/';

        $query = $request->query->all();

        $newToken = $service->encrypt($path, $query);

        return redirect('/' . $newToken);
    }
}
