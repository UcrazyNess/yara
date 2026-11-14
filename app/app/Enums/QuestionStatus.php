<?php

namespace App\Enums;

enum QuestionStatus: string
{
    case REJECTED = 'rejected';
    case ANSWERED = 'answered';
    case WAITING = 'waiting';
}