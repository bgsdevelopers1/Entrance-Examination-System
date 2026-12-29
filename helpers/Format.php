<?php
declare(strict_types=1);

class Format
{
    public function formatDate(?string $date): string
    {
        if (empty($date)) {
            return '';
        }
        $ts = strtotime($date);
        return $ts === false ? '' : date('F j, Y, g:i a', $ts);
    }

    public function textShorten(string $text, int $limit = 400): string
    {
        if (strlen($text) <= $limit) {
            return $text;
        }
        $short = substr($text, 0, $limit);
        $lastSpace = strrpos($short, ' ');
        if ($lastSpace !== false) {
            $short = substr($short, 0, $lastSpace);
        }
        return $short . '...';
    }

    /**
     * Normalize plain-text input without HTML-encoding passwords or raw data.
     * Use e() when outputting to HTML.
     */
    public function validation(mixed $data): string
    {
        return trim((string) ($data ?? ''));
    }

    public function title(): string
    {
        $path = $_SERVER['SCRIPT_FILENAME'] ?? 'index.php';
        $title = basename($path, '.php');
        if ($title === 'index') {
            $title = 'Home';
        }
        return ucfirst($title);
    }
}
