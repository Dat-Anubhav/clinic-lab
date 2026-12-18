<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Enums\MemberStatus;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'name',
        'age',
        'email',
        'status',
    ];

   
    protected function casts(): array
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

    public function resolveRouteBinding($value, $field = null): ?self 
    {
        if (! is_numeric($value) || (int) $value <= 0) {
            return null;// return null makes laravel to respond with 404 Not Found when the route parameter is invalid, instead of throwing an exception.
        }

        $id = (int) $value;

        return new self([
            'id'=> $id,
            'name'=> "Member {$id}",
            'email'=> "member{$id}@example.com",
            'age'=> 50,
            'status'=> MemberStatus::Active->value,
        ]);  
    }
    

}
