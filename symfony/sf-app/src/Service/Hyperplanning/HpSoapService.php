<?php

namespace App\Service\Hyperplanning;

use App\Entity\Apprenticeship;
use App\Entity\Company;
use App\Entity\Hp\LogHpSoap;
use App\Entity\Hp\Promotion;
use App\Entity\Hp\Td;
use App\Entity\Igor\Classroom;
use App\Entity\Igor\ClassroomCategory;
use App\Entity\Igor\Course;
use App\Entity\Igor\Registration;
use App\Entity\Student;
use App\Entity\Teacher;
use App\Entity\Tutor;
use App\Entity\Year;
use Doctrine\Common\Util\ClassUtils;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use SoapClient;
use Symfony\Component\Console\Input\StringInput;
use Symfony\Component\Console\Output\ConsoleOutput;
use Symfony\Component\Console\Style\SymfonyStyle;

class HpSoapService
{
    private array $soapClients = [];
    private SoapClient $soapClient;
    private string $url;
    private array $param;
    private array $errors = [];

    public int $countCalls = 0;

    protected SymfonyStyle $io;

    public function getErrors()
    {
        $errors = $this->errors;
        $this->errors = [];
        return $errors;
    }

    public function __construct(
        public LoggerInterface $logger,
        public EntityManagerInterface $entityManager,
    ) {
        $this->io = new SymfonyStyle(new StringInput(''), new ConsoleOutput());
    }

    public function init(Year $year, $hpParameters)
    {
        if (!key_exists($year->getName(), $hpParameters)) {
            throw new \Exception('HpSoapService::Init() Unknown year ' . $year->getName());
        }

        $url = $hpParameters[$year->getName()]['HP_WSDL'];
        $login = $hpParameters[$year->getName()]['HP_LOGIN'];
        $pwd = $hpParameters[$year->getName()]['HP_PWD'];
        $options = [
            "login" => $login,
            "password" => $pwd,
            "compression" => 48,
            "exceptions" => true,
            "stream_context" => stream_context_create([
                'ssl' => [
                    // set some SSL/TLS specific options
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                ]
            ]),
        ];
        ini_set('default_socket_timeout', 180);
        $this->soapClient = new \SoapClient($url, $options);
    }

    // todo: on garde ca?
//    private function isKnownFault(\SoapFault $f, array $messages = []): bool
//    {
//        foreach ($messages as $message) {
//            if (false !== strpos($f->getMessage(), $message)) {
//                $this->logger->warning($f->getMessage());
//                return true;
//            }
//        }
//        $this->logger->error($f->getMessage());
//        return false;
//    }

    public function call($function, $obj = null)
    {
        $this->countCalls++;
        return function () use ($function, $obj) {
            try {
                $res = $this->soapClient->$function(...func_get_args());

                return ['res' => $res, 'error' => null];
            } catch (\SoapFault $f) {
                $error = $this->manageFault($function, func_get_args(), $f, $obj);
                $this->errors[] = $error;
                return [
                    'res' => null,
                    'error' => $error,
                ];
            }
        };
    }

    public function setObj(LogHpSoap &$log, $obj)
    {
        if ($obj) {
            match (ClassUtils::getClass($obj)) {
                Student::class => $log->setStudent($obj),
                Teacher::class => $log->setTeacher($obj),
                Td::class => $log->setTd($obj),
                Promotion::class => $log->setPromotion($obj),
                Classroom::class => $log->setClassroom($obj),
                ClassroomCategory::class => $log->setClassroomCategory($obj),
                Course::class => $log->setCourse($obj),
                Registration::class => $log->setRegistration($obj),
                Company::class => $log->setCompany($obj),
                Tutor::class => $log->setTutor($obj),
                Apprenticeship::class => $log->setApprenticeship($obj),
            };
        }
    }

    public function manageFault($function, $args, \SoapFault $f, $obj): string
    {
        $logMsg = $f->getMessage() . ': ' . $function . ' with args' . json_encode($args);

        if (false !== strpos($f->getMessage(), 'Cet article existe déjà')) {
            $this->logger->info($logMsg);
            $log = new LogHpSoap();
            $this->setObj($log, $obj);
            $log->setType('info');
            $log->setMessage($logMsg);
            $this->entityManager->persist($log);
            $this->entityManager->flush($log);
            return 'OBJECT_EXIST';
        }

        if (
            false !== strpos($f->getMessage(), 'Creation avec UID-identifiant impossible')
            && $function === 'CreerEtudiantAvecIdentifiant'
        ) {
            $this->logger->info($logMsg);
            $log = new LogHpSoap();
            $this->setObj($log, $obj);
            $log->setType('info');
            $log->setMessage($logMsg);
            $this->entityManager->persist($log);
            $this->entityManager->flush($log);
            return 'OBJECT_EXIST';
        }

        $messages = key_exists($function, $this->messages) ? $this->messages[$function] : [];
        foreach ($messages as $message) {
            $message = str_replace('#hpUid#', $args[0], $message);
            if (false !== strpos($f->getMessage(), $message)) {
                $this->logger->warning($logMsg);

                $log = new LogHpSoap();
                $this->setObj($log, $obj);
                $log->setType('warning');
                $log->setMessage($logMsg);
                $this->entityManager->persist($log);
                $this->entityManager->flush($log);
                return 'ERROR';
            }
        }
        $this->logger->error($logMsg);
        $log = new LogHpSoap();
        $this->setObj($log, $obj);
        $log->setType('error');
        $log->setMessage($logMsg);
        $this->entityManager->persist($log);
        $this->entityManager->flush($log);

        return 'UNKNOWN_ERROR';
    }

    private array $messages = [
        'CreerSalleAvecIdentifiant' => ['Cet article existe déjà'],
        'SupprimerSalle' => ['La clé de salle #hpUid# n\'est pas valide.'],
        'ModifierNomSalle' => ['La clé de salle #hpUid# n\'est pas valide.'],
    ];
}
