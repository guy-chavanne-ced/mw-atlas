<?php

namespace App\Command\dev;

use App\Command\MwCommand;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Contracts\Service\Attribute\Required;
use App\Service\Igor\SqlIgorService;

#[AsCommand(
    name: 'app:dev:sql',
)]
class SqlCommand extends MwCommand
{
    #[Required] public SqlIgorService $sqlIgorService;

    public SymfonyStyle $io;

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $this->io = $io;
        $io->title('-[ exec SQL query ]-');

        dump(count($this->sqlIgorService->getIgorAP()) . ' AP');
        dump(count($this->sqlIgorService->getIgorBrand()) . ' Brand');
        dump(count($this->sqlIgorService->getIgorBuilding()) . ' Building');
        dump(count($this->sqlIgorService->getIgorCampus()) . ' Campus');
        dump(count($this->sqlIgorService->getIgorPromotion()) . ' Promotion');
        dump(count($this->sqlIgorService->getIgorTd()) . ' Td');
        dump(count($this->sqlIgorService->getIgorClassroom()) . ' Classroom');
        dump(count($this->sqlIgorService->getIgorClassroomCategory()) . ' ClassroomCategory');
        dump(count($this->sqlIgorService->getIgorContract()) . ' Contract');
        dump(count($this->sqlIgorService->getIgorContractLine()) . ' ContractLine');
        dump(count($this->sqlIgorService->getIgorRegistration()) . ' Registration');
        dump(count($this->sqlIgorService->getIgorStudent()) . ' Student');
        dump(count($this->sqlIgorService->getIgorTeacher()) . ' Teacher');
        dump(count($this->sqlIgorService->getIgorRegion()) . ' Region');
        dump(count($this->sqlIgorService->getIgorAccountingEstablishment()) . ' Etablissements Comptable');

        return Command::SUCCESS;
    }
}
