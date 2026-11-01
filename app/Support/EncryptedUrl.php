<?php

namespace App\Support;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use JsonException;
use RuntimeException;
use Throwable;

final class EncryptedUrl
{
    private const DEFAULT_TTL = 86400;
    private const MAX_TTL = 604800;
    private const MAX_TOKEN_LENGTH = 16000;
    private const MAX_QUERY_JSON_LENGTH = 8192;
    private const MAX_QUERY_DEPTH = 8;
    private const MAX_NONCE_LENGTH = 32;

    public function encrypt(
        string $path,
        array $query = [],
        ?int $ttl = null
    ): string {
        $path = $this->validatePath($path);

        $ttl ??= self::DEFAULT_TTL;

        if ($ttl < 1 || $ttl > self::MAX_TTL) {
            throw new RuntimeException(
                'URL lifetime must be between 1 second and 7 days.'
            );
        }

        $this->validateQuery($query);

        $payload = [
            'version' => 1,
            'path' => $path,
            'query' => $query,
            'expires_at' => now()->timestamp + $ttl,
            'nonce' => Str::random(self::MAX_NONCE_LENGTH),
        ];

        try {
            $json = json_encode(
                $payload,
                JSON_THROW_ON_ERROR
            );
        } catch (JsonException $exception) {
            throw new RuntimeException(
                'Unable to encode URL payload.',
                previous: $exception
            );
        }

        $encrypted = Crypt::encryptString($json);

        return rtrim(
            strtr(base64_encode($encrypted), '+/', '-_'),
            '='
        );
    }

    public function decrypt(string $token): array
    {
        if (
            $token === ''
            || strlen($token) > self::MAX_TOKEN_LENGTH
            || ! preg_match('/\A[A-Za-z0-9_-]+\z/', $token)
        ) {
            throw new RuntimeException(
                'Invalid encrypted URL token.'
            );
        }

        try {
            $base64 = strtr($token, '-_', '+/');

            $base64 .= str_repeat(
                '=',
                (4 - strlen($base64) % 4) % 4
            );

            $encrypted = base64_decode($base64, true);

            if ($encrypted === false) {
                throw new RuntimeException(
                    'Invalid encrypted URL encoding.'
                );
            }

            $json = Crypt::decryptString($encrypted);

            $payload = json_decode(
                $json,
                true,
                32,
                JSON_THROW_ON_ERROR
            );
        } catch (Throwable $exception) {
            throw new RuntimeException(
                'Invalid or tampered encrypted URL.',
                previous: $exception
            );
        }

        if (
            ! is_array($payload)
            || ($payload['version'] ?? null) !== 1
            || ! is_string($payload['path'] ?? null)
            || ! is_array($payload['query'] ?? null)
            || ! is_int($payload['expires_at'] ?? null)
            || ! is_string($payload['nonce'] ?? null)
            || strlen($payload['nonce']) !== self::MAX_NONCE_LENGTH
        ) {
            throw new RuntimeException(
                'Invalid encrypted URL payload.'
            );
        }

        if ($payload['expires_at'] <= now()->timestamp) {
            throw new RuntimeException(
                'This encrypted URL has expired.'
            );
        }

        $payload['path'] = $this->validatePath(
            $payload['path']
        );

        $this->validateQuery($payload['query']);

        return $payload;
    }

    private function validateQuery(array $query): void
    {
        try {
            $json = json_encode(
                $query,
                JSON_THROW_ON_ERROR,
                32
            );
        } catch (JsonException $exception) {
            throw new RuntimeException(
                'Invalid URL query data.',
                previous: $exception
            );
        }

        if (strlen($json) > self::MAX_QUERY_JSON_LENGTH) {
            throw new RuntimeException(
                'URL query data is too large.'
            );
        }

        if ($this->getArrayDepth($query) > self::MAX_QUERY_DEPTH) {
            throw new RuntimeException(
                'URL query data is too deeply nested.'
            );
        }
    }

    private function getArrayDepth(array $data): int
    {
        $maxDepth = 0;

        foreach ($data as $value) {
            if (is_array($value)) {
                $maxDepth = max(
                    $maxDepth,
                    1 + $this->getArrayDepth($value)
                );
            }
        }

        return $maxDepth;
    }

    private function validatePath(string $path): string
    {
        if (
            $path === ''
            || strlen($path) > 2048
            || $path[0] !== '/'
            || str_starts_with($path, '//')
            || str_contains($path, '\\')
            || str_contains($path, "\0")
            || preg_match('/[\r\n]/', $path)
        ) {
            throw new RuntimeException(
                'Invalid relative URL path.'
            );
        }

        $pathOnly = parse_url($path, PHP_URL_PATH);

        if (! is_string($pathOnly) || $pathOnly === '') {
            throw new RuntimeException(
                'Invalid URL path.'
            );
        }

        $decodedPath = $pathOnly;

        for ($i = 0; $i < 3; $i++) {
            $nextPath = rawurldecode($decodedPath);

            if ($nextPath === $decodedPath) {
                break;
            }

            $decodedPath = $nextPath;
        }

        if (
            str_contains($decodedPath, '\\')
            || str_contains($decodedPath, "\0")
            || preg_match('/[\r\n]/', $decodedPath)
        ) {
            throw new RuntimeException(
                'Invalid URL path.'
            );
        }

        foreach (explode('/', $decodedPath) as $segment) {
            if ($segment === '.' || $segment === '..') {
                throw new RuntimeException(
                    'Invalid URL path segment.'
                );
            }
        }

        return $path;
    }
}
