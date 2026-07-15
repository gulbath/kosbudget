<?php
namespace App\Events;

class CategoryUpdated extends BaseEvent
{
    public function getModuleName(): string
    {
        return 'Category';
    }
}
