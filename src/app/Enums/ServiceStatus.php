<?php

namespace App\Enums;

enum ServiceStatus: string
{
    case Waiting = 'waiting';
    case Progress = 'progress';
    case OnHold = 'on_hold';
    case Done = 'done';
    case Picked = 'picked';

    public function label(): string
    {
        return match ($this) {
            self::Waiting => 'Menunggu',
            self::Progress => 'Dikerjakan',
            self::OnHold => 'Ditahan',
            self::Done => 'Selesai',
            self::Picked => 'Sudah Diambil',
        };
    }
}
