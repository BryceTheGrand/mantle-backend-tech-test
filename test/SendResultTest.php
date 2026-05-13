<?php

declare(strict_types= 1);

namespace Mantledevelopment\PhpTest\Tests;

use Mantledevelopment\PhpTest\SendResult;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Test;

final class SendResultTest extends TestCase
{
  #[Test]
  public function it_has_gets_for_success_and_id(): void {
    $result = new SendResult(true, 'SMS_123');
    $this->assertEquals('SMS_123', $result->getReferenceId());
    $this->assertEquals(true, $result->isSuccess());
  }

  #[Test]
  public function it_can_show_failure(): void {
    $result = new SendResult(false, 'SMS_123');
    $this->assertEquals('SMS_123', $result->getReferenceId());
    $this->assertEquals(false, $result->isSuccess());
  }
}