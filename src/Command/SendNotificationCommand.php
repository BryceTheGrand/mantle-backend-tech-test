<?php

declare(strict_types=1);

namespace Mantledevelopment\PhpTest\Command;

use Mantledevelopment\PhpTest\Exception\UnsupportedChannelException;
use Mantledevelopment\PhpTest\Notification;
use Mantledevelopment\PhpTest\NotificationServiceInterface;
use Mantledevelopment\PhpTest\NotificationType;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;
use Mantledevelopment\PhpTest\Exception\SendingException;

#[AsCommand(name: 'app:send_notification', description: 'Sends a notification')]
class SendNotificationCommand
{
  public function __construct(
    private NotificationServiceInterface $notificationService
  ) {
  }

  public function __invoke(
    #[Argument('The channel to send on.', suggestedValues: ['Email', 'SMS'])]
    string $channel,
    #[Argument('The recipient of the message.')]
    string $recipient,
    #[Argument('The message to send.')]
    string $message,
    SymfonyStyle $io
  ): int {
    try {
      $notificationType = NotificationType::from($channel);
      $notification = new Notification($notificationType, $recipient, $message);
      $result = $this->notificationService->sendNotification($notification);

      $io->success(sprintf('Noficiation sent! Reference is %s', $result->getReferenceId()));

      return Command::SUCCESS;
    } catch (\ValueError $e) {
      $io->error(sprintf('Invalid channel %s. Supported channels are Email and SMS.', $channel));
      return Command::FAILURE;
    } catch (\InvalidArgumentException | SendingException | UnsupportedChannelException $e) {
      $io->error($e->getMessage());
      return Command::FAILURE;
    }
  }
}
