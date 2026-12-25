<?php

namespace Tests\Unit;

use App\Models\User;
use PHPUnit\Framework\TestCase;

class AffiliateCodeTest extends TestCase
{
    public function test_affiliate_codes_are_stable_and_unique_per_user_id(): void
    {
        $firstCode = User::affiliateCodeForId(42);
        $sameUserCode = User::affiliateCodeForId(42);
        $secondUserCode = User::affiliateCodeForId(43);

        $this->assertSame('AFF_42', $firstCode);
        $this->assertSame($firstCode, $sameUserCode);
        $this->assertNotSame($firstCode, $secondUserCode);
    }

    public function test_coupon_prefix_uses_name_phone_and_affiliate_code(): void
    {
        $user = new User();
        $user->id = 64;
        $user->name = 'Gaurav Sharma';
        $user->phone_number = '987687683';
        $user->affiliate_code = User::affiliateCodeForId(64);

        $prefix = $user->couponCodePrefix();

        $this->assertSame('Gaur7683_AFF_64_', $prefix);
        $this->assertSame('Gaur7683_AFF_64_SAVE10', $prefix . 'SAVE10');
    }
}
