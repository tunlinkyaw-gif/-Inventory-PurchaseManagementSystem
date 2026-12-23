<?php

namespace App\Enums;

enum MovementSourceType: string
{
    case Purchase = 'purchase';
    case Manual = 'manual';
}
