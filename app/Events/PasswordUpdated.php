<?php
namespace App\Events;

class PasswordUpdated extends BaseEvent
{
    public function getModuleName(): string
    {
        return 'Profile';
    }
}
