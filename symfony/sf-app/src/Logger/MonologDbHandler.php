<?php

namespace App\Logger;

use App\Entity\LogDomain;
use App\Enum\ErrorLogDomainEnum;
use App\Logger\Exception\MonologDbException;
use Doctrine\ORM\EntityManagerInterface;
use Monolog\Handler\AbstractProcessingHandler;
use Monolog\LogRecord;
use Symfony\Contracts\Translation\TranslatorInterface;

class MonologDbHandler extends AbstractProcessingHandler
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly TranslatorInterface $translator,
    ) {
        parent::__construct();
    }

    protected function write(LogRecord $record): void
    {
        if (empty($record->context['type'])) {
            throw new MonologDbException($this->translator->trans('monolog_db.context_type_key_mandatory'));
        }

        if (!$record->context['type'] instanceof ErrorLogDomainEnum) {
            throw new MonologDbException($this->translator->trans('monolog_db.not_error_log_domain_enum_instance'));
        }

        $logEntry = (new LogDomain())
            ->setMessage($record->message)
            ->setLevel($record->level->value)
            ->setType($record->context['type']->value)
            ->setExtra($record->extra);

        $this->entityManager->persist($logEntry);
        $this->entityManager->flush();
    }
}
