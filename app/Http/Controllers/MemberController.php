<?php

namespace App\Http\Controllers;

use App\Services\RiskScoreCalculator;
use Illuminate\Http\Request;
use App\Models\Member;        

class MemberController extends Controller
{
    function __construct(private readonly RiskScoreCalculator $riskScoreCalculator)
    {
        // --- IGNORE ---
    }  

    public function show(Member $member)
    {
        $riskScore = $this->riskScoreCalculator->calculate($member);

        return response()->json([// returning json as for now we don't have blade templates for this, but we can change it later if needed
            'id' => $member->id,
            'name' => $member->name,
            'email' => $member->email,
            'age' => $member->age,
            'status' => $member->status->value,
            'statusLabel' => $member->status->label(),
            // 'member' => $member,
            'riskScore' => $riskScore,
        ]);
    }
}
