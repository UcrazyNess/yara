<?php

namespace App\Enums;

enum MessageOwner: string
{
    case LAWYER = 'lawyer';
    case USER = 'user';
}