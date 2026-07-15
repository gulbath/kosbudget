<?php
namespace App\Events;

class WalletCreated extends BaseEvent
{
    public function getModuleName(): string
    {
        return 'Wallet';
    }
}
