<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class FormSpamGuard
{
    public const MIN_SECONDS = 4;

    public const MAX_SECONDS = 3600;

    /**
     * @return array{token: string, started: int}
     */
    public static function issued(): array
    {
        $started = time();

        return [
            'started' => $started,
            'token' => Crypt::encryptString((string) $started),
        ];
    }

    /**
     * Hidden honeypot + signed form-open timestamp.
     *
     * @return array<string, mixed>
     */
    public static function rules(): array
    {
        return [
            'website' => ['nullable', 'string', 'max:0'],
            'form_started' => ['required', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function messages(): array
    {
        return [
            'website.max' => 'Unable to submit this form. Please try again.',
            'form_started.required' => 'Unable to submit this form. Please refresh the page and try again.',
        ];
    }

    /**
     * Block bots: filled honeypot, too-fast submit, too-old token, rate limit, spam content.
     *
     * @param  list<string>  $textFields
     *
     * @throws ValidationException
     */
    public static function assertClean(Request $request, string $bucket, array $textFields = ['contact_name', 'message', 'company_name']): void
    {
        $honeypot = trim((string) $request->input('website', ''));
        if ($honeypot !== '') {
            self::reject($request, $bucket, 'honeypot');
        }

        self::assertTiming($request);

        $key = 'form-spam:'.$bucket.':'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 4)) {
            self::reject($request, $bucket, 'rate_limit', retry: true);
        }
        RateLimiter::hit($key, 600);

        $email = strtolower(trim((string) $request->input('email', '')));
        if ($email !== '' && self::isDisposableEmail($email)) {
            self::reject($request, $bucket, 'disposable_email');
        }

        $blob = strtolower(implode("\n", array_map(
            fn (string $field) => (string) $request->input($field, ''),
            $textFields
        )));

        if (self::looksLikeSpam($blob, $email)) {
            self::reject($request, $bucket, 'content');
        }
    }

    /**
     * @throws ValidationException
     */
    public static function assertTiming(Request $request): void
    {
        $token = (string) $request->input('form_started', '');

        try {
            $started = (int) Crypt::decryptString($token);
        } catch (\Throwable) {
            throw ValidationException::withMessages([
                'message' => 'Unable to submit this form. Please refresh the page and try again.',
            ]);
        }

        $elapsed = time() - $started;

        if ($elapsed < self::MIN_SECONDS) {
            throw ValidationException::withMessages([
                'message' => 'Please wait a moment and submit again.',
            ]);
        }

        if ($elapsed > self::MAX_SECONDS || $started > time() + 30) {
            throw ValidationException::withMessages([
                'message' => 'This form expired. Please refresh the page and try again.',
            ]);
        }
    }

    public static function looksLikeSpam(string $text, string $email = ''): bool
    {
        $haystack = $text."\n".$email;

        if (preg_match('/[\x{0400}-\x{04FF}]{4,}/u', $haystack) === 1) {
            return true;
        }

        $needles = [
            'kunirtyrt',
            'anarthyrt',
            'peskartyhrt',
            'sekalubanik',
            'вам перевод',
            'получить тут',
            'забрать тут',
            'crypto',
            'bitcoin',
            'seo ranking',
            'guest post',
            'backlink',
            'casino',
            'viagra',
            'cialis',
            'porn',
            'xxx',
            'loan offer',
            'whatsapp marketing',
        ];

        foreach ($needles as $needle) {
            if (str_contains($haystack, $needle)) {
                return true;
            }
        }

        $linkCount = preg_match_all('/https?:\/\/|www\./i', $haystack) ?: 0;
        if ($linkCount >= 2) {
            return true;
        }

        if (preg_match('/\b(t\.me|bit\.ly|tinyurl|goo\.gl)\b/i', $haystack) === 1) {
            return true;
        }

        return false;
    }

    public static function isDisposableEmail(string $email): bool
    {
        $domain = strtolower((string) substr(strrchr($email, '@') ?: '', 1));

        $blocked = [
            'mailinator.com',
            'guerrillamail.com',
            '10minutemail.com',
            'tempmail.com',
            'throwawaymail.com',
            'yopmail.com',
            'sharklasers.com',
            'guerrillamailblock.com',
            'grr.la',
            'trashmail.com',
            'getnada.com',
            'temp-mail.org',
        ];

        return $domain !== '' && in_array($domain, $blocked, true);
    }

    /**
     * @throws ValidationException
     */
    private static function reject(Request $request, string $bucket, string $reason, bool $retry = false): never
    {
        Log::info('Public form blocked as spam.', [
            'bucket' => $bucket,
            'reason' => $reason,
            'ip' => $request->ip(),
            'email' => $request->input('email'),
        ]);

        $message = $retry
            ? 'Too many attempts. Please wait a few minutes and try again.'
            : 'Unable to submit this form. Please try again.';

        throw ValidationException::withMessages([
            'message' => $message,
        ]);
    }
}
