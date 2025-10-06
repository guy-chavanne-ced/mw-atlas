<?php

namespace App\Command\ManageMw;

use App\Service\MailerService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:manageMw:sendStartupEmail',
)]
class SendStartupEmailCommand extends Command
{
    #[Required] public MailerInterface $mailer;
    #[Required] public MailerService $mailerService;

    public function __construct(
        private string $appEnv,
        private string $appYear,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $email = (new Email())
            ->from('noreply.middleware@competences-developpement.fr')
            ->subject('HpMw ' . $this->appEnv . $this->appYear . ' startup')
            ->html(
                vsprintf('<p>HpMw %s%s startup on %s</p>', [
                    $this->appEnv,
                    $this->appYear,
                    (new \DateTime('now'))->format('Y-m-d H:i:s')
                ])
            );

        $recipients = $this->mailerService->getEmails('sendStartupEmail');

        foreach ($recipients as $recipient) {
            $email->addTo(trim($recipient));
        }

        try {
            $this->mailer->send($email);
        } catch (\Exception) {
        }

        return Command::SUCCESS;
    }
}
