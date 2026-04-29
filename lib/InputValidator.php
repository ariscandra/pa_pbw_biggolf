<?php
declare(strict_types=1);

final class InputValidator
{
    public static function normalizeText(
        mixed $value,
        bool $collapseWhitespace = true,
    ): string {
        if (!is_string($value)) {
            return "";
        }
        $text = trim($value);
        if ($collapseWhitespace) {
            $text = trim(preg_replace("/\s+/u", " ", $text) ?? "");
        }
        return $text;
    }

    public static function length(string $value): int
    {
        return function_exists("mb_strlen")
            ? mb_strlen($value, "UTF-8")
            : strlen($value);
    }

    public static function containsEmoji(string $value): bool
    {
        return preg_match('/[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}\x{FE0F}]/u', $value) === 1;
    }

    public static function strictInt(
        mixed $value,
        int $min,
        int $max,
    ): ?int {
        if (is_int($value)) {
            $int = $value;
        } elseif (is_string($value)) {
            $trimmed = trim($value);
            if ($trimmed === "" || !preg_match('/^-?\d+$/', $trimmed)) {
                return null;
            }
            $int = (int) $trimmed;
        } else {
            return null;
        }
        if ($int < $min || $int > $max) {
            return null;
        }
        return $int;
    }

    public static function isHexToken(string $token, int $length = 32): bool
    {
        return strlen($token) === $length &&
            preg_match('/^[a-f0-9]+$/', $token) === 1;
    }

    public static function isAllowedUsername(string $username): bool
    {
        return preg_match('/^[A-Za-z0-9._-]{3,64}$/', $username) === 1;
    }

    public static function isEmailOrPhone(string $contact): bool
    {
        $trimmed = trim($contact);
        if ($trimmed === "") {
            return false;
        }
        if (filter_var($trimmed, FILTER_VALIDATE_EMAIL) !== false) {
            return true;
        }
        $normalizedPhone = preg_replace('/[\s\-\(\)\.]/', "", $trimmed);
        if (!is_string($normalizedPhone)) {
            return false;
        }
        if (preg_match('/^\+?\d{8,16}$/', $normalizedPhone) !== 1) {
            return false;
        }
        return true;
    }
}
