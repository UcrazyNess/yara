<?php

namespace App\Enums;

enum PostStatus: string
{
    case DRAFT = 'draft';
    case PUBLISHED = 'published';
    case READY_TO_PUBLISH = 'ready_to_publish';
}