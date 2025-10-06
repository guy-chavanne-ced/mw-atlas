<?php

namespace App\Event;

use App\Enum\ErrorSourceEnum;
use Symfony\Contracts\EventDispatcher\Event;

class AppErrorEvent extends Event
{
    public function __construct(
        private \Exception $exception,
        private ErrorSourceEnum $errorSource,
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

    public function getErrorSource(): ErrorSourceEnum
    {
        return $this->errorSource;
    }

    public function setErrorSource(ErrorSourceEnum $errorSource): void
    {
        $this->errorSource = $errorSource;
    }
}
