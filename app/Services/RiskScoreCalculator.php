<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\MemberStatus;
use App\Models\Member;

class RiskScoreCalculator
{
    public function calculate(Member $member): int
    {
        $score =  match($this)
        {
            $member->age>=65 => 60,
            $member->age>=45 => 35,
            default => 15
        }

        $statusAdjustment = match($member->status)
        {
            
        }
        
    }
}