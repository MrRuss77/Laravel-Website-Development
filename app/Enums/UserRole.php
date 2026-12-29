<?php

namespace App\Enums;

enum UserRole: string
{
    case Donor = 'donor';
    case Seeker = 'seeker';
    case Admin = 'admin';

    /**
     * The roles a visitor may choose on the registration page.
     * Admin is left out on purpose.
     *
     * @return array<int, self>
     */
    public static function publicRoles(): array
    {
        return [self::Donor, self::Seeker];
    }

    /**
     * The name shown to people, for example "Donor".
     */
    public function label(): string
    {
        return ucfirst($this->value);
    }

    /**
     * The name of this role's dashboard route, for example "donor.dashboard".
     */
    public function dashboardRoute(): string
    {
        return $this->value.'.dashboard';
    }
}
