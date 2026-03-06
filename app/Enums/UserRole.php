<?php

namespace App\Enums;

enum UserRole: string
{
    case SYSADMIN = 'sysadmin';
    case LIBRARIAN = 'librarian';
    case MEMBER = 'member';
}
