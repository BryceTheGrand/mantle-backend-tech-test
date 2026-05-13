<?php

declare(strict_types= 1);

namespace Mantledevelopment\PhpTest\Tests;

use Mantledevelopment\PhpTest\Channel\EmailSendingService;
use Mantledevelopment\PhpTest\Channel\SMSSendingService;
use Mantledevelopment\PhpTest\NotificationService;
use Mantledevelopment\PhpTest\Notification;
use Mantledevelopment\PhpTest\NotificationType;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Test;

final class NotificationServiceTest extends TestCase
{
  #[Test]
  public function it_can_send_email_notification(): void {
    $service = new NotificationService([new EmailSendingService()]);
    $res = $service->sendNotification((new Notification(NotificationType::Email, 'elvincbryce@gmail.com', 'what is up?')));
    self::assertTrue($res->isSuccess());
  }

  #[Test]
  public function it_can_send_sms_notification(): void {
    $service = new NotificationService([new SMSSendingService()]);
    $res = $service->sendNotification((new Notification(NotificationType::SMS,'+441234567890', 'lenny face')));
    self::assertTrue($res->isSuccess());
  }
}