<?php

namespace App\Logger\Processor;

use App\Logger\Exception\MonologDbException;
use App\Logger\Interface\ExtraSerializer;
use Monolog\LogRecord;
use Symfony\Contracts\Translation\TranslatorInterface;

class ExtraProcessor
{
    private TranslatorInterface $translator;

    public function __construct(
        TranslatorInterface $translator,
    ) {
        $this->translator = $translator;
    }

    public function __invoke(LogRecord $record): LogRecord
    {
        if (empty($record['context']['extra'])) {
            return $record;
        }

        if (!$record->context['extra'] instanceof ExtraSerializer) {
            throw new MonologDbException($this->translator->trans('monolog_db.not_extra_serializer_instance'));
        }

        $record->extra = $record->context['extra']->extraSerialize();

        return $record;
    }
}
