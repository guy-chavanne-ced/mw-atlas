<?php

namespace App\Command;

use App\Entity\CommandStatus;
use App\Entity\LogCommand;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\ArgvInput;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\ConsoleOutput;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Lock\LockFactory;
use Symfony\Component\Lock\LockInterface;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;

abstract class MwCommand extends Command
{
    protected const WAITING = true;
    protected const QUIT = false;
    protected const NO_LOCK = null;

    public ?string $result = null;
    public int $logCommandId;

    public SymfonyStyle $io;
    private LockInterface $lock;
    protected ?bool $blocking = MwCommand::QUIT;

    protected int $var = 1;

    private bool $commandStarted = false;
    private string $yearName = '';

    public function __construct(
        protected readonly EntityManagerInterface $entityManager,
        private readonly LoggerInterface $logger,
        public LockFactory $lockFactory
    ) {
        parent::__construct();
        $input = new ArgvInput();
        $output = new ConsoleOutput();
        $this->io = new SymfonyStyle($input, $output);

        ini_set('memory_limit', '-1');
    }

    public function run(InputInterface $input, OutputInterface $output): int
    {
        // Initialisation ici, quand la commande est réellement exécutée
        $this->io = new SymfonyStyle($input, $output);
        $this->lock = $this->lockFactory->createLock($this->getName());

        if ($this->blocking !== MwCommand::NO_LOCK && !$this->lock->acquire($this->blocking)) {
            if (!$this->blocking) {
                $this->io->warning('\'' . $this->getName() . '\' already in progress, exiting.');

                return Command::FAILURE;
            }
        }

        $this->startCommand($input);
        $this->commandStarted = true;

        $result = parent::run($input, $output);

        $this->endCommand();

        return $result;
    }

    public function startCommand(InputInterface $input): void
    {
        if ($this->commandStarted) {
            return;
        }


        if (key_exists('yearName', $input->getOptions()) && $input->getOption('yearName')) {
            $this->yearName = $input->getOption('yearName');
            $this->yearName && $this->yearName = ' ' . $this->yearName;
        }

        $name = $this->getName() . $this->yearName;
        $this->logger->info("Démarrage de la commande: " . $name);

        $status = $this->entityManager->getRepository(CommandStatus::class)->findOneBy(['commandName' => $name]);
        if (!$status) {
            $status = new CommandStatus();
            $status->setCommandName($name);
            $status->setIsEnabled(true);
            $this->entityManager->persist($status);
            $this->entityManager->flush();
        }

        if (!$status->isIsEnabled()) {
            $this->io?->warning("Commande '$name' désactivée, sortie.");
            exit(0);
        }

        $logCommand = new LogCommand();
        $logCommand->setCommand($name);
        $logCommand->setStartAt(new \DateTimeImmutable());
        $this->entityManager->persist($logCommand);
        $this->entityManager->flush();
    }

    public function endCommand(): void
    {
        if (!$this->commandStarted) {
            return;
        }

        $name = $this->getName() . $this->yearName;
        $this->logger->info("Fin de la commande: " . $name);

        $logCommandEnd = $this->entityManager->getRepository(LogCommand::class)->findOneBy(
            ['command' => $name],
            ['id' => 'DESC']
        );
        if ($logCommandEnd) {
            $logCommandEnd->setStopAt(new \DateTimeImmutable('now'));
            $logCommandEnd->setResult($this->result);
            $this->entityManager->persist($logCommandEnd);
            $this->entityManager->flush();
        }
    }

    public function lauchCommand($commands)
    {
        foreach ($commands as $command) {
            try {
                $this->logger->info(
                    (new \DateTime())->format("Y-m-d H:i:s") . ' : Démarrage de la commande: ' . $command[0]
                );
                $this->io->writeln(
                    (new \DateTime())->format("Y-m-d H:i:s") . ' : '
                    . $this->getDefaultName() . ': Démarrage de la commande: ' . $command[0]
                );
                $process = new Process(
                    array_merge(['/usr/local/bin/php', $_ENV["APP_FOLDER"] . '/bin/console'], $command)
                );
                $process->setTimeout(120 * 60);
                $process->setIdleTimeout(90 * 60);

                $process->run();
                // Vérifier le résultat de l'exécution de la commande
                if ($process->isSuccessful()) {
                    $this->io->writeln($process->getOutput());
                    $this->io->info(
                        $this->getDefaultName() . ': La commande ' . $command[0] . ' a été exécutée avec succès.'
                    );
                } else {
                    $this->io->error(
                        'Une erreur s\'est produite lors de l\'exécution de la commande ' . $command[0] . ':'
                    );
                    $this->io->writeln($process->getErrorOutput());
                    throw new ProcessFailedException($process);
                }
            } catch (\Exception) {
            }
        }
    }

    public function getExecutionTime(): void
    {
        $name = $this->getDefaultName();
        $executionTime = microtime(true) - $_SERVER['REQUEST_TIME_FLOAT'];
        if ($executionTime >= 1) {
            $minutes = floor($executionTime / 60);
            $seconds = round(fmod($executionTime, 60));

            if ($minutes) {
                $formattedTime = $minutes . ' min ' . $seconds . 's';
            } else {
                $formattedTime = $seconds . 's';
            }
        } else {
            $formattedTime = number_format($executionTime * 1000, 2) . ' ms';
        }
        if ($name) {
            $this->logger->info('Script ' . $name . ' executed in ' . $formattedTime . '');
            $this->io->success('Script ' . $name . ' executed in ' . $formattedTime . '');
        } else {
            $this->logger->info("Script executed in " . $formattedTime);
            $this->io->note("Script executed in " . $formattedTime);
        }
    }

    public function __destruct()
    {
        if ($this->commandStarted) {
            $this->endCommand();
            $this->getExecutionTime();
        }
    }
}
