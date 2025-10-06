<?php

namespace App\Command\IgorInvoice;

use App\Service\Igor\IgorInvoiceService;
use App\Service\MailerService;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Contracts\Service\Attribute\Required;
use Yectep\PhpSpreadsheetBundle\Factory;

#[AsCommand(
    name: 'IgorInvoiceImport',
    description: 'Add a short description for your command',
)]
class IgorInvoiceImportCommand extends Command
{
    #[Required] public IgorInvoiceService $igorInvoiceService;
    #[Required] public MailerService $mailerService;
    #[Required] public MailerInterface $mailer;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $datas = $this->igorInvoiceService->getIgorInvoice();
        if (empty($datas)) {
            $io->writeln('<bg=blue> no error ');
            return Command::SUCCESS;
        } else {
            $io->writeln('<error>' . count($datas) . ' errors found');
        }

        $factory = new Factory();
        $spreadsheet = $factory->createSpreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $header = array_keys($datas[0]);

        foreach ($header as $column => $head) {
            $sheet->setCellValue([$column + 1, 1], $head);
        }

        foreach ($datas as $k => $data) {
            $column = 1;
            foreach ($header as $head) {
                $sheet->setCellValue([$column++, $k + 2], $data[$head]);
            }
        }
        $writerXlsx = IOFactory::createWriter(
            $spreadsheet,
            'Xlsx'
        );

        $fileName = sys_get_temp_dir() . '/' . 'igorInvoice.xlsx';
        $writerXlsx->save($fileName);

        $email = (new Email())
            ->from('noreply.middleware@competences-developpement.fr')
            ->subject('Liste des comptes clients IGOR avec un problème de Siret')
            ->html(
                '<p>Bonjour,</p><p>Veuillez trouver en pièce jointe, le suivi des comptes clients Igor avec un '
                . 'problème de Siret (Siret manquant ou incorrect)</p><p>Ce mail est généré automatiquement, merci de '
                . 'ne pas répondre à ce mail.</p>'
            )
            ->attachFromPath($fileName);

        $email->addTo('pierre.stadler@competences-developpement.fr');
        $email->addTo('anwar.bakhtaoui@competences-developpement.fr');

        try {
            $this->mailer->send($email);
            $io->writeln('email is <comment>sent');
        } catch (\Exception $e) {
            $io->writeln('<error>cannot sent email');
        }
        unlink($fileName);
        return Command::SUCCESS;
    }
}
