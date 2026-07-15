<?php
namespace App\Events;

class WalletUpdated extends BaseEvent
{
    public function getModuleName(): string
    {
        return 'Wallet';
    }
}
