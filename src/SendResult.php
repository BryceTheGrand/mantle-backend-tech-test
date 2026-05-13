<?php

namespace Mantledevelopment\PhpTest;


// I believe this is how you do this in PHP
// but PHP hard
// send help

final class SendResult
{
    public function __construct(
        public readonly bool $success,
        public readonly string $referenceId,
    ) {}

    public function isSuccess(): bool {
      return $this->success;
    }

    public function getReferenceId(): string {
      return $this->referenceId;
    }
}