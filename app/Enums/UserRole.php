<?php

namespace App\Enums;

enum UserRole: string
{
    case Donor = 'donor';
    case Requester = 'requester';
    case Admin = 'admin';
}
