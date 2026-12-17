<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Enums\MemberStatus;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'status',
    ];

   
    protected function cast(): array
    {
        return [
            'age'=> 'integer',
            'status'=> MemberStatus::class,
        ];

    } /**
     * cast() Automatically translates raw database values into strict PHP types when reading,
     * and converts them back to database-compatible formats when saving.
     *
     * - 'age' => 'integer': Ensures $member->age is always a true int, not a numeric string.
     * - 'status' => MemberStatus::class: Converts DB string (e.g. 'active') <-> MemberStatus enum object,
     *   allowing direct enum method calls ($member->status->label()) and throwing ValueError on invalid values.
     *
     *
    * @return array<string, string>
    */
}
