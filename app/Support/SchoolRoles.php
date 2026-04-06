<?php

namespace App\Support;

class SchoolRoles
{
    public const SUPER_ADMIN = 'Super Admin';

    public const ADMIN = 'Admin';

    public const TEACHER = 'Teacher';

    public const ACCOUNTANT = 'Accountant';

    public const PARENT = 'Parent';

    public const STUDENT = 'Student';

    public static function all(): array
    {
        return [
            self::SUPER_ADMIN,
            self::ADMIN,
            self::TEACHER,
            self::ACCOUNTANT,
            self::PARENT,
            self::STUDENT,
        ];
    }
}
