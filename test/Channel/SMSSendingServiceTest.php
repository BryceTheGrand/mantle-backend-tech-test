<?php

declare(strict_types= 1);

namespace Mantledevelopment\PhpTest\Tests\Channel;

use Mantledevelopment\PhpTest\Channel\SMSSendingService;
use Mantledevelopment\PhpTest\Exception\SendingException;
use Mantledevelopment\PhpTest\NotificationInterface;
use Mantledevelopment\PhpTest\NotificationType;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Test;

final class SMSSendingServiceTest extends TestCase
{
  #[Test]
  public function it_fails_when_phone_number_is_invalid(): void {
    $service = new SMSSendingService();
    $this->expectException(SendingException::class);
    $notification = $service->send($this->makeNotification('oops not a phone number', 'howdy'));
    self::assertFalse($notification->isSuccess());
  }

  #[Test]
  public function it_fails_on_us_phone_number(): void {
    $service = new SMSSendingService();
    $this->expectException(SendingException::class);
    $notification = $service->send($this->makeNotification('+12899285368', 'howdy'));
    self::assertFalse($notification->isSuccess());
  }

  #[Test]
  public function it_can_send_notification(): void {
    $service = new SMSSendingService();
    $notification = $service->send($this->makeNotification('+447123456789', 'what is up?'));
    self::assertTrue($notification->isSuccess());
  }

  #[Test]
  public function it_fails_when_msg_is_blank(): void {
    $service = new SMSSendingService();
    $this->expectException(SendingException::class);
    $notification = $service->send($this->makeNotification('+447123456789',''));
    self::assertFalse($notification->isSuccess());
  }

  private function makeNotification(string $recipient, string $message): NotificationInterface {
    return new class($recipient, $message) implements NotificationInterface {
      public function __construct(
        private readonly string $recipient,
        private readonly string $message
      ) {
      }

      public function getType(): NotificationType
      {
        return NotificationType::SMS;
      }

      public function getRecipient(): string
      {
        return $this->recipient;
      }

      public function getMessage(): string
      {
        return $this->message;
      }
    };
  }
}