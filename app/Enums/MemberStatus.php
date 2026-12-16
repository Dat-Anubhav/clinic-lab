<?php
 declare(strict_types=1);

 namespace App\Enums;

 enum MemberStatus: string
 {
     case Active = 'active';

     case Pending = 'pending';

     case Disenrolled = 'disenrolled';

     case Deceased = 'deceased';

     public function label(): string
     {
        return match($this) {
            self::Active => 'Active Member',
            self::Pending=>'Pending Enrollment',
            self::Disenrolled=>'Disenrolled',
            self::Deceased=>'Deceased Member',
        };
     }
 }

