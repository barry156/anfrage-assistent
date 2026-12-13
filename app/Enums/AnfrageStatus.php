<?php

namespace App\Enums;

enum AnfrageStatus: string
{
    case Neu = 'neu';
    case Analysiert = 'analysiert';
    case Freigegeben = 'freigegeben';

    public function label(): string
    {
        return match ($this) {
            self::Neu => 'Neu',
            self::Analysiert => 'Analysiert',
            self::Freigegeben => 'Freigegeben',
        };
    }
}
