<?php

declare(strict_types= 1);

namespace Mantledevelopment\PhpTest\Tests\Channel;

use Mantledevelopment\PhpTest\Channel\EmailSendingService;
use Mantledevelopment\PhpTest\Exception\SendingException;
use Mantledevelopment\PhpTest\NotificationInterface;
use Mantledevelopment\PhpTest\NotificationType;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Test;

final class EmailSendingServiceTest extends TestCase
{
  #[Test]
  public function it_fails_when_email_is_invalid(): void {
    $service = new EmailSendingService();
    $this->expectException(SendingException::class);
    $notification = $service->send($this->makeNotification('oops not an email', 'howdy'));
    self::assertFalse($notification->isSuccess());
  }

  #[Test]
  public function it_can_send_notification(): void {
    $service = new EmailSendingService();
    $notification = $service->send($this->makeNotification('elvincbryce@gmail.com', 'what is up?'));
    self::assertTrue($notification->isSuccess());
  }

  #[Test]
  public function it_fails_when_msg_is_blank(): void {
    $service = new EmailSendingService();
    $this->expectException(SendingException::class);
    $notification = $service->send($this->makeNotification('a@b.com',''));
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
        return NotificationType::Email;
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