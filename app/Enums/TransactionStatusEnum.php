<?php

namespace App\Enums;

enum TransactionStatusEnum: int
{
    case Order = 1;
    case Process = 2;
    case Send = 3;
    case Done = 4;

    public function label(): string
    {
        return match ($this) {
            self::Order => 'Pesan',
            self::Process => 'Diproses',
            self::Send => 'Dikirim',
            self::Done => 'Selesai',
        };
    }
}
