<?php

namespace App\Enum;

enum TeamsStatusEnum: string
{
    case LINK_CREATION_SUCCESS = 'create_link_ok';
    case LINK_CREATION_FAILED = 'create_link_ko';
    case LINK_UPDATE_SUCCESS = 'update_link_ok';
    case LINK_UPDATE_FAILED = 'update_link_ko';
    case LINK_DELETE_SUCCESS = 'delete_link_ok';
    case LINK_DELETE_FAILED = 'delete_link_ko';
    case LINK_SENT_TO_HP_SUCCESS = 'sent_to_hp_ok';
    case LINK_SENT_TO_HP_FAILED = 'sent_to_hp_ko';
}
