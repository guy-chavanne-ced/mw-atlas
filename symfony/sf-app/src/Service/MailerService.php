<?php

namespace App\Service;

use App\Entity\MailingList;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Contracts\Service\Attribute\Required;

class MailerService
{
    #[Required] public EntityManagerInterface $entityManager;
    #[Required] public MailerInterface $mailer;

    public function __construct(public string $env)
    {
    }

    public function getEmails($listName)
    {
        $emails = [];
        foreach (
            $this->entityManager->getRepository(MailingList::class)->findBy([
                'command' =>
                    mb_strtoupper($this->env) === 'DEV'
                        ? 'default'
                        : $listName
            ]) ?: [] as $list
        ) {
            $emails[] = $list->getEmail();
        }

        return $emails;
    }
}
