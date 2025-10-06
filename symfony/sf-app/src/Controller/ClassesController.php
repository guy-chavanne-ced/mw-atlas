<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

class ClassesController
{
    // #[Route('/classes')]
    // public function allClasses(): Response
    // {
    //     $hpService = new hpService;

    //     // URL du document WSDL de HYPERPLANNING Service web
    //     $WSDL = "http://l-extdatcd2-lab.comdev.groupe.loc/hpdatasw/wsdl/RpcEncoded";

    //     // L'identifiant et le mot de passe
    //     $LOGIN = "SPR";
    //     $PASS = "okpiIUe9H27aQhiRcrHv";

    //     // Creation du client SOAP
    //     $client = new SoapClient($WSDL, array('login' => $LOGIN, 'password' => $PASS));

    //     $array = $hpService->getClasses($client, "2023-04-04", "2023-04-05");


    //     dd($array);
    // }

    #[Route('/home', name: "home")]
    public function getMe(): Response
    {
        $response = new JsonResponse("me", 200);
        $response->headers->set("Content-Type", "application/json");
        return $response;
    }
}
