<?php

namespace App\Support;

class VideoEmbed
{
    /**
     * Turn an admin-entered https URL into a safe player description.
     *
     * @return array{type: string, src: string}|null
     */
    public static function resolve(?string $url): ?array
    {
        $url = trim((string) $url);

        if ($url === '' || ! str_starts_with($url, 'https://')) {
            return null;
        }

        $parts = parse_url($url);
        $host = (string) preg_replace('/^(www\.|m\.)/', '', strtolower((string) ($parts['host'] ?? '')));
        $path = (string) ($parts['path'] ?? '');

        parse_str((string) ($parts['query'] ?? ''), $query);

        if (in_array($host, ['youtube.com', 'youtube-nocookie.com', 'youtu.be'], true)) {
            $id = '';

            if ($host === 'youtu.be') {
                $id = trim($path, '/');
            } elseif ($path === '/watch') {
                $id = (string) ($query['v'] ?? '');
            } elseif (preg_match('#^/(?:embed|shorts|live)/([A-Za-z0-9_-]{11})#', $path, $matches) === 1) {
                $id = $matches[1];
            }

            if (preg_match('/^[A-Za-z0-9_-]{11}$/', $id) === 1) {
                return [
                    'type' => 'iframe',
                    'src' => "https://www.youtube-nocookie.com/embed/{$id}?rel=0&modestbranding=1",
                ];
            }

            return null;
        }

        if (
            ($host === 'vimeo.com' && preg_match('#^/(\d+)#', $path, $matches) === 1)
            || ($host === 'player.vimeo.com' && preg_match('#^/video/(\d+)#', $path, $matches) === 1)
        ) {
            return [
                'type' => 'iframe',
                'src' => "https://player.vimeo.com/video/{$matches[1]}",
            ];
        }

        if (preg_match('/\.(mp4|webm|ogg)$/i', $path) === 1) {
            return [
                'type' => 'file',
                'src' => $url,
            ];
        }

        return null;
    }
}