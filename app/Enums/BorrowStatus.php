<?php

namespace App\Enums;

enum BorrowStatus: string
{
    case ISSUED = 'issued';
    case RETURNED = 'returned';
    case OVERDUE = 'overdue';
}
