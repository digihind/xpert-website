<?php

namespace App\Support;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Validation\ValidationException;

class MathCaptcha
{
    /**
     * @return array{a: int, b: int, op: string, question: string, token: string}
     */
    public static function challenge(): array
    {
        $a = random_int(1, 9);
        $b = random_int(1, 9);
        $answer = $a + $b;

        // Signed token travels with the form — avoids session loss between GET and POST.
        $token = Crypt::encryptString(json_encode([
            'answer' => $answer,
            'exp' => now()->addMinutes(30)->timestamp,
        ], JSON_THROW_ON_ERROR));

        return [
            'a' => $a,
            'b' => $b,
            'op' => '+',
            'question' => "{$a} + {$b}",
            'token' => $token,
        ];
    }

    public static function rules(): array
    {
        return [
            'captcha_answer' => ['required', 'integer'],
            'captcha_token' => ['required', 'string'],
        ];
    }

    public static function messages(): array
    {
        return [
            'captcha_answer.required' => 'Please solve the security question.',
            'captcha_answer.integer' => 'Enter a whole number for the security question.',
            'captcha_token.required' => 'Security check expired. Please refresh the page and try again.',
        ];
    }

    /**
     * Validate the submitted answer against the signed captcha token.
     *
     * @throws ValidationException
     */
    public static function assertValid(mixed $answer, mixed $token = null): void
    {
        $token ??= request()->input('captcha_token');

        try {
            $payload = json_decode(Crypt::decryptString((string) $token), true, 8, JSON_THROW_ON_ERROR);
        } catch (DecryptException|\JsonException $e) {
            throw ValidationException::withMessages([
                'captcha_answer' => 'Incorrect security answer. Please try again.',
            ]);
        }

        if (
            ! is_array($payload)
            || ! isset($payload['answer'], $payload['exp'])
            || (int) $payload['exp'] < time()
            || ! is_numeric($answer)
            || (int) $answer !== (int) $payload['answer']
        ) {
            throw ValidationException::withMessages([
                'captcha_answer' => 'Incorrect security answer. Please try again.',
            ]);
        }
    }
}
