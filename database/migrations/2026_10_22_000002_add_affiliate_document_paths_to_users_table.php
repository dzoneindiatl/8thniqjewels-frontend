<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('pan_document_path')->nullable();
            $table->string('aadhaar_front_document_path')->nullable();
            $table->string('aadhaar_back_document_path')->nullable();
            $table->string('gst_front_document_path')->nullable();
            $table->string('gst_back_document_path')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'pan_document_path',
                'aadhaar_front_document_path',
                'aadhaar_back_document_path',
                'gst_front_document_path',
                'gst_back_document_path',
            ]);
        });
    }
};
