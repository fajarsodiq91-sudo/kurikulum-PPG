<?php

namespace App\Listeners;

use Illuminate\Notifications\Events\NotificationSending;
use Illuminate\Support\Str;

/**
 * Cancels a mail notification to an address on a domain reserved by RFC 2606/6761 (e.g. a
 * placeholder `@example.com` account). The SMTP server rejects those with a 554, and because
 * Notification::send() delivers to recipients one after another, that single rejection would
 * otherwise abort delivery to every remaining recipient.
 */
class SkipUndeliverableMailRecipients
{
    private const RESERVED_DOMAINS = ['example.com', 'example.net', 'example.org'];

    private const RESERVED_TLDS = ['example', 'test', 'invalid', 'localhost'];

    public function handle(NotificationSending $event): ?bool
    {
        if ($event->channel !== 'mail') {
            return null;
        }

        $email = $event->notifiable->routeNotificationFor('mail', $event->notification);

        if (! is_string($email) || ! self::isReservedAddress($email)) {
            return null;
        }

        return false;
    }

    public static function isReservedAddress(string $email): bool
    {
        $domain = Str::lower(Str::afterLast($email, '@'));

        foreach (self::RESERVED_DOMAINS as $reserved) {
            if ($domain === $reserved || Str::endsWith($domain, '.'.$reserved)) {
                return true;
            }
        }

        return in_array(Str::afterLast($domain, '.'), self::RESERVED_TLDS, true);
    }
}
