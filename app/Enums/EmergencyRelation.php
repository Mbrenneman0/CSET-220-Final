<?php

namespace App\Enums;

enum EmergencyRelation: string {
    case SON = 'son';
    case DAUGHTER = 'daughter';
    case FRIEND = 'friend';
    case BROTHER = 'brother';
    case SISTER = 'sister';
    case GRANDCHILD = 'grandchild';
    case OTHER = 'other';
}