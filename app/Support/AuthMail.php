<?php

namespace App\Support;

use Illuminate\Notifications\Messages\MailMessage;
use Throwable;

class AuthMail
{
    public static function localeFor(object $notifiable): string
    {
        $locale = (string) ($notifiable->locale ?? app()->getLocale());

        if (str_starts_with($locale, 'fr')) {
            return 'fr';
        }

        if (str_starts_with($locale, 'en')) {
            return 'en';
        }

        return app()->getLocale() === 'en' ? 'en' : 'fr';
    }

    public static function withLocale(object $notifiable, callable $callback): mixed
    {
        $previous = app()->getLocale();
        app()->setLocale(self::localeFor($notifiable));

        try {
            return $callback();
        } finally {
            app()->setLocale($previous);
        }
    }

    public static function html(
        object $notifiable,
        string $subjectKey,
        string $introKey,
        ?string $actionTextKey = null,
        ?string $actionUrl = null,
        array $lineKeys = [],
        array $introReplace = [],
    ): MailMessage {
        return self::withLocale($notifiable, function () use ($notifiable, $subjectKey, $introKey, $actionTextKey, $actionUrl, $lineKeys, $introReplace) {
            $name = (string) ($notifiable->full_name ?: $notifiable->email);
            $lines = [];
            foreach ($lineKeys as $key => $replace) {
                if (is_int($key)) {
                    $lines[] = __($replace, $introReplace);
                } else {
                    $lines[] = __($key, array_merge($introReplace, $replace));
                }
            }

            return (new MailMessage)
                ->subject(__($subjectKey, $introReplace))
                ->view('emails.auth', [
                    'greeting' => __('site.auth.mail.hello', ['name' => $name]),
                    'intro' => __($introKey, $introReplace),
                    'actionText' => $actionTextKey ? __($actionTextKey) : null,
                    'actionUrl' => $actionUrl,
                    'lines' => $lines,
                ]);
        });
    }

    public static function attempt(callable $send): bool
    {
        try {
            $send();

            return true;
        } catch (Throwable $e) {
            report($e);

            return false;
        }
    }
}
