<?php

namespace App\Forms;

use App\ContentTypes\Home;
use App\Notifications\ContactMessageReceived;
use App\Rules\Turnstile;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use Psyao\Kami\Content\Entry;
use Psyao\Kami\Forms\Form;
use Psyao\Kami\Forms\Submission;

/**
 * The contact modal's terminal-prompt form. Kami stores each Submission, keeps
 * it 12 months (its default retention), and delivers it after the response
 * through {@see ContactMessageReceived}: a mail and, when configured, a kChat card.
 */
final class ContactForm extends Form
{
    public const int MAX_SUBJECT = 150;

    public const int MAX_EMAIL = 255;

    public const int MAX_MESSAGE = 5000;

    /** Not `contact`: the Form's id would clash with the `#contact` section, a public anchor. */
    public function handle(): string
    {
        return 'contact_form';
    }

    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return [
            'subject' => ['required', 'string', 'max:'.self::MAX_SUBJECT],
            'email' => ['required', 'email:rfc', 'max:'.self::MAX_EMAIL],
            'message' => ['required', 'string', 'max:'.self::MAX_MESSAGE],
        ];
    }

    /**
     * The Turnstile token, a Visitor check whose value Kami never stores. Off,
     * with a warning in production, while `services.turnstile` lacks a key.
     *
     * @return array<string, list<Turnstile>>
     */
    public function checks(): array
    {
        if (! self::isTurnstileEnabled()) {
            if (app()->isProduction()) {
                Log::warning('Turnstile is off: TURNSTILE_SITE_KEY or TURNSTILE_SECRET_KEY is not set.');
            }

            return [];
        }

        $email = $this->recipients()[0] ?? null;

        return ['cf-turnstile-response' => [new Turnstile(
            config('services.turnstile.secret_key'),
            (string) parse_url(config('app.url'), PHP_URL_HOST),
            $email === null ? __('site.contact.form.error') : __('site.contact.form.turnstile', ['email' => $email]),
        )]];
    }

    public static function isTurnstileEnabled(): bool
    {
        return filled(config('services.turnstile.site_key')) && filled(config('services.turnstile.secret_key'));
    }

    /**
     * The Home's shared `contact_email`, read whatever the Home's visibility in
     * the current Locale: a delivery runs after the response or inside a Tick.
     *
     * @return list<string>
     */
    public function recipients(): array
    {
        $email = Entry::query()->ofType(Home::class)->withUnpublished()->first()?->contact_email;

        return filled($email) ? [$email] : [];
    }

    public function replyTo(): string
    {
        return 'email';
    }

    public function notification(Submission $submission): Notification
    {
        return new ContactMessageReceived($this, $submission);
    }
}
