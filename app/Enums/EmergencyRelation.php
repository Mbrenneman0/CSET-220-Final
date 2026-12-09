<?php

namespace App\Enums;

enum EmergencyRelation: string
{
    case MOTHER = 'mother';
    case FATHER = 'father';
    case SON = 'son';
    case DAUGHTER = 'daughter';
    case FRIEND = 'friend';
    case BROTHER = 'brother';
    case SISTER = 'sister';
    case GRANDSON = 'grandson';
    case GRANDDAUGHTER = 'granddaughter';
    case OTHER = 'other';
}
