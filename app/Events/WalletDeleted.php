<?php
namespace App\Events;

class WalletDeleted extends BaseEvent
{
    public function getModuleName(): string
    {
        return 'Wallet';
    }
}
