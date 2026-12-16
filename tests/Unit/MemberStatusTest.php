<?php
declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\MemberStatus;
use PHPUnit\Framework\Attributes\Test;//Run this method as a test, even if its name does not start with the word test.
use PHPUnit\Framework\TestCase;

class MemberStatusTest extends TestCase
{
    //[Test]
    public function testLabel(): void
    {
        $this->assertSame('Active Member', MemberStatus::Active->label());
        $this->assertSame('Pending Enrollment', MemberStatus::Pending->label());
        $this->assertSame('Disenrolled', MemberStatus::Disenrolled->label());
        $this->assertSame('Deceased Member', MemberStatus::Deceased->label());
    }

    public function testEnumValues(): void
    {
        $this->assertSame('active', MemberStatus::Active->value);
        $this->assertSame('pending', MemberStatus::Pending->value);
        $this->assertSame('disenrolled', MemberStatus::Disenrolled->value);
        $this->assertSame('deceased', MemberStatus::Deceased->value);
    }
}
