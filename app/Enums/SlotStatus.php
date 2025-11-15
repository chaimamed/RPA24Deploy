<?php
namespace App\Enums;

enum SlotStatus: string
{
    case Free = 'free';
    case Assigned = 'assigned';
    case Active = 'active';
    case Blocked = 'blocked';
}