<?php

namespace App\Command\dev;

use App\Command\MwCommand;
use SoapClient;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:dev:test-wshp',
    description: 'Test WS HP.',
    hidden: false
)]
class TestWSHPCommand extends MwCommand
{
    protected const WSDL_TYPE_INTERFACE_COURS = 'IHpSvcWCours';
    protected const WSDL_TYPE_INTERFACE_AUTRES = 'IHpSvcWAdmin';

    /**
     * Objet HYPER PLANNING : Cours
     */
    protected $objHpCours = null;
    /**
     * Objet HYPER PLANNING : Outils
     */
    protected $objHpAutres = null;


    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $io->title('-[ Demarrage des Test WS HP ]-');

        if (!$this->objHpCours) {
            $this->connectWebservice('Cours');
        }
        if (!$this->objHpAutres) {
            $this->connectWebservice('Autres');
        }

        $coursesKeys = $this->objHpCours->RestreindreTableauDeCoursAuxCoursPlaces($this->objHpCours->TousLesCours());
        dump("Number of courses : " . count($coursesKeys));

        // Il faut travailler sur le cours père qui peut être un cours simple,
        // puis sur le cours fils si le père a des fils
        foreach ($coursesKeys as $clesCours) {
            if ($this->objHpCours->CoursEstUnCoursSimple($clesCours)) {
                // Je suis dans le traitement du cours simple (c'est un cours père qui peu avoir plusieur séance placer
                // le même jour même heure sur plusieurs semaine)
                $TabSeanceCours = $this->objHpCours->DetailDesSeancesPlaceesDuCours($clesCours);

                foreach ($TabSeanceCours as $SeanceDesCours) {
                    sort($SeanceDesCours->TableauSalle);
                    sort($SeanceDesCours->TableauTDOption);
                    sort($SeanceDesCours->TableauEnseignant);

                    // Calcul de la durée du cours à afficher en HH:mm car la donné est indiqué en décimal 2,75
                    // correspond à 2h45
                    $MinutesDuree = '';
                    $dureeCours = $this->objHpAutres->HpSvcWDureeEnHeureMinute($SeanceDesCours->Duree, $MinutesDuree);
                    dump($this->objHpCours->DateDerniereModificationCours($clesCours));
                    dump($this->objHpCours->ReferenceCours($clesCours));
                }
            } elseif ($this->objHpCours->CoursEstUnCoursPere($clesCours)) {
                $TableauClesCoursFils = $this->objHpCours->CoursFilsDeCoursPere($clesCours);

                foreach ($TableauClesCoursFils as $cleCoursFils) {
                    if ($this->objHpCours->CoursEstUnCoursFils($cleCoursFils)) {
                        $TabSeanceCours = $this->objHpCours->DetailDesSeancesPlaceesDuCours($cleCoursFils);

                        foreach ($TabSeanceCours as $SeanceDesCours) {
                            sort($SeanceDesCours->TableauSalle);
                            sort($SeanceDesCours->TableauTDOption);
                            sort($SeanceDesCours->TableauEnseignant);

                            // Calcul de la durée du cours à afficher en HH:mm car la donné est indiqué en décimal
                            // 2,75 correspond à 2h45
                            $MinutesDuree = '';
                            $dureeCours = $this->objHpAutres->HpSvcWDureeEnHeureMinute(
                                $SeanceDesCours->Duree,
                                $MinutesDuree
                            );
                            dump($this->objHpCours->DateDerniereModificationCours($cleCoursFils));
                            dump($this->objHpCours->ReferenceCours($clesCours));
                        }
                    }
                }
            }
        }


        return Command::SUCCESS;
    }


    /**
     * Création d'une instance SOAP du webservice
     * @return boolean
     */
    public function connectWebservice($type_interface = '')
    {
        $context = stream_context_create([
            'ssl' => [
                // set some SSL/TLS specific options
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            ]
        ]);

        $param = array();
        $param['login'] = $_ENV["HP_LOGIN"];
        $param['password'] = $_ENV["HP_PASS"];
        $param['compression'] = SOAP_COMPRESSION_ACCEPT | SOAP_COMPRESSION_GZIP | SOAP_COMPRESSION_DEFLATE;
        $param['exceptions'] = true;
        $param['cache_wsdl'] = WSDL_CACHE_MEMORY;
        $param['stream_context'] = $context;

        // --- On défini l'url du webservice si elle n'est pas fournie --- //
        $url = $_ENV["HP_WSDL"];

        $statut = false;
        try {
            // --- Personalisation de l'url du webservice en fonction du type d'interface --- //
            switch ($type_interface) {
                case 'Cours':
                    if (substr($url, -1) != '/') {
                        $url .= '/';
                    }
                    $url .= self::WSDL_TYPE_INTERFACE_COURS;
                    $this->objHpCours = new SoapClient($url, $param);
                    if ($this->objHpCours) {
                        $statut = true;
                    }
                    break;
                case 'Autres':
                    if (substr($url, -1) != '/') {
                        $url .= '/';
                    }
                    $url .= self::WSDL_TYPE_INTERFACE_AUTRES;
                    $this->objHpAutres = new SoapClient($url, $param);
                    if ($this->objHpAutres) {
                        $statut = true;
                    }
                    break;
            }
        } catch (\Throwable $e) {
            dump('Connection au ws ' . $type_interface . ' impossible');
        }

        return $statut;
    }
}
