<?php

namespace App\Enum;

enum HpSoapInterfaceEnum: string
{
    case MATIERES = 'IHpSvcWMatieres';
    case MODULE_ET_CURSUS = 'IHpSvcWModulesCursus';
    case COURS = 'IHpSvcWCours';
    case COURS_ANNULES = 'IHpSvcWCoursAnnules';
    case ENSEIGNANTS = 'IHpSvcWEnseignants';
    case ETUDIANTS = 'IHpSvcWEtudiants';
    case OUTILS = 'IHpSvcWAdmin';
    case AUTRES = 'IHpSvcWAutres';
    case COMMUNICATION = 'IHpSvcWCommunication';
    case UTILISATEURS = 'IHpSvcWUtilisateurs';
    case ABSENCES = 'IHpSvcWAbsences';
    case FAMILLES = 'IHpSvcWFamilles';
    case PROMOTIONS = 'IHpSvcWPromotions';
    case TD_OPTIONS = 'IHpSvcWTDOptions';
    case SALLES = 'IHpSvcWSalles';
}
