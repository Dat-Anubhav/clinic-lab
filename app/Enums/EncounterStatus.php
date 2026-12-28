<?php

declare(strict_types=1);
namespace App\Enums;

use Illuminate\Console\Scheduling\Schedule;

enum EncounterStatus: string
{
    case Scheduled = 'scheduled';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match($this){
            self::Scheduled => 'Scheduled',
            self::Completed => 'Completed',
            self::Cancelled => 'Cancelled',
        };
    }
}
