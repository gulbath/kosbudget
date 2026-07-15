<?php
namespace App\Events;

class BillDeleted extends BaseEvent
{
    public function getModuleName(): string
    {
        return 'Bill';
    }
}
