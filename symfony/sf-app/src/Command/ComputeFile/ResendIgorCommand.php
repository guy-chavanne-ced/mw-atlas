<?php

namespace App\Command\ComputeFile;

use App\Entity\Igor\Course;
use App\Service\Igor\IgorCourseService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Contracts\Service\Attribute\Required;

#[AsCommand(
    name: 'app:computeFile:ResendIgor',
)]
class ResendIgorCommand extends Command
{
    #[Required] public IgorCourseService $igorCourseService;
    #[Required] public EntityManagerInterface $entityManager;

    public function __construct(
        private readonly string $path
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addOption('fileName', null, InputOption::VALUE_REQUIRED, 'fileName');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $fileName = $input->getOption('fileName');

        $count = 0;
        if ($handle = fopen($this->path . '/' . $fileName, "r")) {
            while (($line = fgets($handle)) !== false) {
                if ($count > 0) {
                    $data = explode(';', $line);
                    $mwUid = $data[0];
                    $oldIgorUid = $data[1];

                    $course = $this->entityManager->getRepository(Course::class)->find($mwUid);

                    $payload = $this->igorCourseService->getPayload($course);
                    $payload['idCours'] = null;

                    $response = $this->igorCourseService->send($payload, 'POST');

                    $newIgorUid = '';
                    $code = '000';
                    try {
                        $code = $response->getStatusCode();
                        if ($code === Response::HTTP_CREATED) {
                            $data = json_decode($response->getContent(), true);
                            $newIgorUid = $data['idCours'];
                            $course->setIgorUid($newIgorUid);
                            $this->entityManager->persist($course);
                            $this->entityManager->flush();
                        }
                    } catch (\Exception) {
                    }
                    $io->writeln("$code;$mwUid;$oldIgorUid;$newIgorUid");
                }
                $count++;
            }

            fclose($handle);
        }

        return Command::SUCCESS;
    }
}
