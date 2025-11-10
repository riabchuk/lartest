<?php

namespace App\Services;

class TicketService
{
    CONST STATUS_NEW = 0;
    CONST STATUS_IN_PROGRESS = 1;
    CONST STATUS_CLOSED = 2;

    public static function statusName($status)
    {
        return match ($status) {
            self::STATUS_NEW => 'New',
            self::STATUS_IN_PROGRESS => 'In Progress',
            self::STATUS_CLOSED => 'Closed',
            default => 'Unknown',
        };
    }

    public static function statusList()
    {
        return [
            self::STATUS_NEW => 'New',
            self::STATUS_IN_PROGRESS => 'In Progress',
            self::STATUS_CLOSED => 'Closed',
        ];
    }
}
