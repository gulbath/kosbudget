<?php
namespace App\Events;

class ProfileUpdated extends BaseEvent
{
    public function getModuleName(): string
    {
        return 'Profile';
    }
}
