<?php

namespace App\Enum\Learning360;

enum CustomFieldEnum: string
{
    case CAMPUS = 'Campus';
    case CIVILITY = 'Civilité';
    case TRACK = 'Cursus';
    case CYCLE = 'Cycle';
    case TRAINING_PERIOD_START = 'Debut_PF';
    case TRAINING_PERIOD_END = 'Fin_PF';
    case FUNCTION = 'Fonction';
    case DISABILITY = 'Handicap';
    case STUDY_MODE = 'Inscription';
    case BRAND = 'Marque';
    case CONTRACT_START = 'Debut_Contrat';
    case CONTRACT_END = 'Fin_Contrat';
}
