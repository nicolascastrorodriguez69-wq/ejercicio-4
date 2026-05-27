<?php

class StringHelper
{
    public function truncate(string $text, int $maxLength, string $suffix = "..."): string
    {
        if ($maxLength <= 0) {
            throw new InvalidArgumentException("El límite debe ser un número positivo mayor a cero.");
        }

        if (mb_strlen($text) <= $maxLength) {
            return $text;
        }

        return mb_substr($text, 0, $maxLength) . $suffix;
    }

    public function toSlug(string $text): string
    {
        $text = mb_strtolower($text);
        $text = preg_replace('/\s+/', '-', $text);
        $text = preg_replace('/[^a-z0-9\-]/', '', $text);
        $text = preg_replace('/-+/', '-', $text);
        return trim($text, '-');
    }

    public function countWords(string $text): int
    {
        if (trim($text) === '') {
            return 0;
        }

        $words = preg_split('/\s+/', trim($text));
        return count($words);
    }
}