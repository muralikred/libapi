<?php

namespace App\Enums;

enum BookStatus: string
{
    case AVAILABLE = 'available';
    case BORROWED = 'borrowed';
    case LOST = 'lost';
    case DAMAGED = 'damaged';
}
