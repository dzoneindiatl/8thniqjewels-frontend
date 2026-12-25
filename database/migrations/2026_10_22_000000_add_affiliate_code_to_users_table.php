<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'affiliate_code')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('affiliate_code', 32)->nullable()->unique();
            });
        }

        DB::table('users')
            ->where('user_role_id', 5)
            ->orderBy('id')
            ->chunkById(500, function ($users) {
                foreach ($users as $user) {
                    if (empty($user->affiliate_code)) {
                        DB::table('users')
                            ->where('id', $user->id)
                            ->update([
                                'affiliate_code' => 'AFF_' . $user->id,
                            ]);
                    }
                }
            });
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'affiliate_code')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropUnique('users_affiliate_code_unique');
                $table->dropColumn('affiliate_code');
            });
        }
    }
};
