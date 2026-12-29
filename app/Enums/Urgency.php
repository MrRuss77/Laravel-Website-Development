<?php

namespace App\Enums;

enum Urgency: string
{
    case Normal = 'normal';
    case Urgent = 'urgent';
    case Critical = 'critical';
}
