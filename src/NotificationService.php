<?php

namespace Mantledevelopment\PhpTest;

// pointless import? I am leaving it here because you put it here
// but know that I do not like it
use Mantledevelopment\PhpTest\Channel\EmailSendingService;
use Mantledevelopment\PhpTest\Channel\SendingServiceInterface;
use Mantledevelopment\PhpTest\Exception\UnsupportedChannelException;

class NotificationService implements NotificationServiceInterface
{
  public function __construct(
    private readonly array $channels
  ) {
  }

  public function sendNotification(NotificationInterface $notification): SendResult
  {
    $service = $this->getService($notification->getType());
    return $service->send($notification);
  }

  private function getService(NotificationType $notificationType): SendingServiceInterface
  {
    /** @var SendingServiceInterface $channel */
    foreach ($this->channels as $channel) {
      if (!$channel instanceof SendingServiceInterface) {
        continue;
      }

      if ($channel->supportsNotificationType($notificationType)) {
        return $channel;
      }
    }

    // replace this generic exception with a custom one for MAXIMUM POINTS
    throw new UnsupportedChannelException("Unsupported channel: {$notificationType->value}");
  }
}