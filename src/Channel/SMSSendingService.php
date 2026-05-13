<?php

// copy paste email service and modify :D

namespace Mantledevelopment\PhpTest\Channel;

use Mantledevelopment\PhpTest\NotificationInterface;
use Mantledevelopment\PhpTest\NotificationType;
use Mantledevelopment\PhpTest\SendResult;
use Mantledevelopment\PhpTest\Exception\SendingException;

/**
 * Service for sending SMS notifications.
 */
class SMSSendingService implements SendingServiceInterface
{
  public function send(NotificationInterface $notification): SendResult
  {
    $recipient = $notification->getRecipient();
    $message = $notification->getMessage();

    if (!$this->validatePhoneNumber($recipient)) {
      throw new SendingException(sprintf(
        'Invalid phone number: %s',
        $recipient
      ));
    }

    if (trim($message) === '') {
      throw new SendingException('Message cannot be empty.');
    }

    return new SendResult(true, 'SMS_' . uniqid());
  }

  private function validatePhoneNumber(string $phoneNumber): bool
  {
    // I couldn't find the fancy validator for phone numbers like y'all
    // did for the emails so I gave up and just used regex ( ͡° ͜ʖ ͡°)
    $normalised = preg_replace('/[\s-]/', '', $phoneNumber);

    return preg_match('/^(?:0\d{10}|\+44\d{10})$/', $normalised) === 1;
  }

  public function supportsNotificationType(NotificationType $type): bool
  {
    return $type === NotificationType::SMS;
  }
}