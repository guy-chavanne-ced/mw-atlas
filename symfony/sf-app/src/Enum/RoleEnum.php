<?php

namespace App\Enum;

enum RoleEnum: string
{
    case ADMINISTRATIVE_DEPARTMENT_MANAGER = 'administrative_department_manager';
    case ADMINISTRATIVE_DIRECTOR = 'administrative_director';
    case ADMINISTRATIVE_MANAGER = 'administrative_manager';
    case PROJECT_MANAGER = 'project_manager';
    case TRAINING_TEAM = 'training_team';
}
