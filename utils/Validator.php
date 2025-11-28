<?php

namespace Utils;

class Validator
{
    /**
     * Higher-order validation function.
     * Accepts a value and a callback and returns the callback's result.
     */
    public static function validate($value, callable $callback): bool
    {
        return (bool) $callback($value);
    }

    /**
     * Username validation: min length 3, only letters, numbers, underscores.
     */
    public static function isValidUsername(string $username): bool
    {
        $username = trim($username);

        if (strlen($username) < 3) {
            return false;
        }

        // Only letters, numbers, underscores
        return (bool) preg_match('/^[A-Za-z0-9_]+$/', $username);
    }

    /**
     * Email validation using filter_var.
     */
    public static function isValidEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Password strength:
     * - at least 8 chars
     * - at least one letter
     * - at least one number
     * - at least one special character
     */
    public static function isStrongPassword(string $password): bool
    {
        if (strlen($password) < 8) {
            return false;
        }

        $hasLetter  = preg_match('/[A-Za-z]/', $password);
        $hasNumber  = preg_match('/[0-9]/', $password);
        $hasSpecial = preg_match('/[\W_]/', $password); // non-word or underscore

        return $hasLetter && $hasNumber && $hasSpecial;
    }
}
