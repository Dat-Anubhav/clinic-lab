<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\MemberStatus;
use App\Models\Member;

class DefaultRiskScoreCalculator implements RiskScoreCalculator
{
    public function calculate(Member $member): int
    {
    $score = match(true){
        $member->age>=65 =>60,
        $member->age>=45 =>35,
        default =>15,

    };

    $statusAdjustment = match(true){
        $member->status === MemberStatus::Active => 0,
        $member->status === MemberStatus::Pending => 10,
        $member->status === MemberStatus::Disenrolled => -20,
        $member->status === MemberStatus::Deceased => -50,
    };
    return $score + $statusAdjustment;
}
}