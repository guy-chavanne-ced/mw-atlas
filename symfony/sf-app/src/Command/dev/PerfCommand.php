<?php

namespace App\Command\dev;

use App\Command\MwCommand;
use App\Service\hpService;
use Exception;
use SoapClient;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:dev:perf',
    description: 'perf.',
    hidden: false,
)]
class PerfCommand extends MwCommand
{
    protected function configure(): void
    {
        $this
            ->addArgument('limit', InputArgument::OPTIONAL, 'Limit with start Time and end Time')
            ->addArgument('startDate', InputArgument::OPTIONAL, 'start Time')
            ->addArgument('endDate', InputArgument::OPTIONAL, 'end Time');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $io->title('-[ Demarrage de la commande pour recuperer les cours HP]-');
        $io->writeln(
            "Started in : "
            . number_format(((microtime(true) - $_SERVER['REQUEST_TIME_FLOAT']) * 1000), 2) . " ms"
        );

        $hpService = new hpService();

        // Creation du client SOAP
        try {
            $client = new SoapClient(
                $_ENV["HP_WSDL"],
                array('login' => $_ENV["HP_LOGIN"], 'password' => $_ENV["HP_PASS"])
            );
        } catch (Exception $ex) {
            $io->error('HP API Error for ' . $_ENV["HP_LOGIN"] . ' | ' . $ex->getMessage());
            //todo logguer une erreur
            return Command::FAILURE;
        }

        $timerStart = microtime(true);

        $coursesKeys = $hpService->getCoursesList($client);

        $io->writeln("Number of courses : " . count($coursesKeys));
        $arrayCourses = $hpService->getClasses($client, $coursesKeys);

        $io->writeln(
            "Done in : " . number_format(((microtime(true) - $timerStart) * 1000), 2) . " ms"
        );

        $timerStart = microtime(true);

        $io->writeln("Nb cours : " . count($arrayCourses) . " elements");

        $io->writeln(
            "Done in : " . number_format(((microtime(true) - $timerStart) * 1000), 2) . " ms"
        );

        $io->note(
            "Script executed in " . number_format(
                ((microtime(true) - $_SERVER['REQUEST_TIME_FLOAT']) * 1000),
                2
            ) . " ms"
        );

        return Command::SUCCESS;
    }
}
