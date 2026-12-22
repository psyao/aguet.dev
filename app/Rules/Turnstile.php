<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Translation\PotentiallyTranslatedString;

/**
 * A Cloudflare Turnstile token, confirmed by siteverify for this site's host and
 * the widget's action. Kami ships no captcha (its ADR 0015, data sovereignty and
 * privacy): aguet.dev adds this one as a Form's own Visitor check, through
 * `ContactForm::checks()`, against spam that passes Kami's honeypot.
 *
 * A siteverify that cannot answer lets the Submission through and logs a warning:
 * the honeypot and the throttle still stand, and a lost message costs more than
 * a spam one.
 */
final class Turnstile implements ValidationRule
{
    public const string VERIFY_URL = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';

    public const string ACTION = 'contact';

    /** Runs on a missing token too, which no-JS posts and most bots send. */
    public bool $implicit = true;

    public function __construct(
        private readonly string $secretKey,
        private readonly string $hostname,
        private readonly string $failure,
    ) {}

    /**
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || $value === '') {
            $fail($this->failure);

            return;
        }

        try {
            $response = Http::asForm()->timeout(5)->post(self::VERIFY_URL, [
                'secret' => $this->secretKey,
                'response' => $value,
            ]);
        } catch (ConnectionException $exception) {
            Log::warning('Turnstile siteverify unreachable: the Submission goes through unchecked.', ['exception' => $exception->getMessage()]);

            return;
        }

        if ($response->serverError()) {
            Log::warning('Turnstile siteverify failed: the Submission goes through unchecked.', ['status' => $response->status()]);

            return;
        }

        if ($response->json('success') !== true
            || $response->json('hostname') !== $this->hostname
            || $response->json('action') !== self::ACTION) {
            $fail($this->failure);
        }
    }
}
