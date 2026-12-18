<?php

declare(strict_types=1);

namespace App\Services;

interface RiskScoreCalculator
{
    public function calculate(Member $member): int;
}