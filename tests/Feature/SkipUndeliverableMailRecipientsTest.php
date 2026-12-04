<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\RegistrationSubmitted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\SentMessage;
use Illuminate\Notifications\Events\NotificationSent;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class SkipUndeliverableMailRecipientsTest extends TestCase
{
    use RefreshDatabase;

    public function test_reserved_domain_recipient_is_skipped_while_others_still_receive_mail(): void
    {
        config(['mail.default' => 'array']);
        Event::fake([NotificationSent::class]);

        $placeholder = User::factory()->create(['email' => 'admin@example.com']);
        $real = User::factory()->create(['email' => 'pengurus@gmail.com']);
        $pending = User::factory()->create(['status' => 'pending']);

        Notification::send([$placeholder, $real], new RegistrationSubmitted($pending));

        Event::assertDispatchedTimes(NotificationSent::class, 1);
        Event::assertDispatched(NotificationSent::class, fn (NotificationSent $event): bool => $event->notifiable->is($real)
            && $event->response instanceof SentMessage);
    }
}
