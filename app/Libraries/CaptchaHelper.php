<?php

namespace App\Libraries;

class CaptchaHelper
{
    /**
     * Get salt key for stateless HMAC verification
     */
    protected static function getSalt(): string
    {
        return (string) (config('Encryption')->key ?? 'silani_captcha_salt_polman_2026');
    }

    /**
     * Generate a simple math question and store solution in session + stateless HMAC token
     */
    public static function generateQuestion(): array
    {
        $a = rand(2, 9);
        $b = rand(1, 9);
        $answer = $a + $b;

        session()->set('captcha_solution', (string) $answer);

        $token = hash_hmac('sha256', (string) $answer, self::getSalt());

        return [
            'question' => "{$a} + {$b}",
            'answer'   => $answer,
            'token'    => $token,
        ];
    }

    /**
     * Verify submitted captcha answer via token or session
     */
    public static function verify(?string $userInput, ?string $token = null): bool
    {
        if ($userInput === null || trim($userInput) === '') {
            return false;
        }

        $input = trim($userInput);

        // 1. Verify via stateless HMAC token (robust against mobile session/cookie drops)
        if (!empty($token)) {
            $expectedToken = hash_hmac('sha256', $input, self::getSalt());
            if (hash_equals($expectedToken, $token)) {
                session()->remove('captcha_solution');
                return true;
            }
        }

        // 2. Fallback verify via PHP session
        $saved = session()->get('captcha_solution');
        if ($saved !== null && $input === (string) $saved) {
            session()->remove('captcha_solution');
            return true;
        }

        return false;
    }
}
