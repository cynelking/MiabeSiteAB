<?php

namespace App\Enums;

enum PostMediaType: string
{
    case Image = 'image';
    case Video = 'video';
    case None = 'none';
}

