<?php

namespace App\Event;

use Symfony\Contracts\EventDispatcher\Event;

class ImportErrorEvent extends Event
{
    public function __construct(
        private \Exception $exception,
    ) {
    }

    public function getException()
    {
        return $this->exception;
    }

    public function setException(\Exception $exception)
    {
        $this->exception = $exception;
    }
}
