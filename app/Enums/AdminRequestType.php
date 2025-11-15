<?php
namespace App\Enums;

enum AdminRequestType: string
{
    case BuyLicense = 'buy_license';
    case BuySlots   = 'buy_slots';
    case Extend     = 'extend_license';
    case Renew      = 'renew_license';
}