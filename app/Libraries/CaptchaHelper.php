<?php

namespace App\Libraries;

class CaptchaHelper
{
    /**
     * Generate a simple math question and store solution in session
     */
    public static function generateQuestion(): array
    {
        $a = rand(2, 9);
        $b = rand(1, 9);
        $operator = '+';
        $answer = $a + $b;

        session()->set('captcha_solution', (string) $answer);

        return [
            'question' => "{$a} + {$b}",
            'answer'   => $answer,
        ];
    }

    /**
     * Verify submitted captcha answer
     */
    public static function verify(?string $userInput): bool
    {
        $saved = session()->get('captcha_solution');
        if ($saved === null || $userInput === null) {
            return false;
        }

        $isValid = (trim($userInput) === (string) $saved);
        // Clear captcha after checking to prevent replay
        session()->remove('captcha_solution');

        return $isValid;
    }
}
