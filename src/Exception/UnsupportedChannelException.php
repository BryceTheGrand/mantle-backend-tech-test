<?php

// I think I need to define this? Getting linting errors otherwise

namespace Mantledevelopment\PhpTest\Exception;

// I will admit, I had to stack overflow this one
// no idea how to do custom exception in PHP
use RuntimeException;

// Thrown on notification failure
class UnsupportedChannelException extends RuntimeException
{
}
