<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'affiliate_code')) {
            return;
        }

        DB::table('users')
            ->where('user_role_id', 5)
            ->orderBy('id')
            ->chunkById(500, function ($users) {
                foreach ($users as $user) {
                    $affiliateCode = 'AFF_' . $user->id;
                    if ($user->affiliate_code !== $affiliateCode) {
                        DB::table('users')
                            ->where('id', $user->id)
                            ->update(['affiliate_code' => $affiliateCode]);
                    }
                }
            });
    }

    public function down(): void
    {
        // Affiliate codes are permanent identifiers and are not reverted.
    }
};
