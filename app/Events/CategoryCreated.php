<?php
namespace App\Events;

class CategoryCreated extends BaseEvent
{
    public function getModuleName(): string
    {
        return 'Category';
    }
}
