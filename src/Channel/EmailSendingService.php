<?php

namespace Mantledevelopment\PhpTest\Channel;

use Mantledevelopment\PhpTest\NotificationInterface;
use Mantledevelopment\PhpTest\NotificationType;
use Mantledevelopment\PhpTest\SendResult;
use Mantledevelopment\PhpTest\Exception\SendingException;

/**
 * Service for sending email notifications.
 */
class EmailSendingService implements SendingServiceInterface
{
    public function send(NotificationInterface $notification): SendResult
    {
      $recipient = $notification->getRecipient();
      $message = $notification->getMessage();

      if (!$this->validateEmail($recipient)) {
          throw new SendingException(sprintf(
            'Invalid email address: %s',
            $recipient
          ));
      }

      if (trim($message) === '') {
          throw new SendingException('Message cannot be empty.');
      }

      return new SendResult(true, 'EMAIL_' . uniqid());
    }

    private function validateEmail(string $email): bool
    {
      // fancy !== is pretty much the same as JS :D
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    public function supportsNotificationType(NotificationType $type): bool
    {
        return $type === NotificationType::Email;
    }
}