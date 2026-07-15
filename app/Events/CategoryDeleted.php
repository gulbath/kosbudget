<?php
namespace App\Events;

class CategoryDeleted extends BaseEvent
{
    public function getModuleName(): string
    {
        return 'Category';
    }
}
