<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // 1. Add the new JSON array column
            if (!Schema::hasColumn('users', 'verification_documents')) {
                $table->json('verification_documents')->nullable()->after('verification_status');
            }

            // 2. Drop the old separate columns so we don't have duplicates/clutter
            if (Schema::hasColumn('users', 'id_photo_path')) {
                $table->dropColumn('id_photo_path');
            }
            if (Schema::hasColumn('users', 'selfie_photo_path')) {
                $table->dropColumn('selfie_photo_path');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Rollback actions
            if (Schema::hasColumn('users', 'verification_documents')) {
                $table->dropColumn('verification_documents');
            }
            $table->string('id_photo_path')->nullable();
            $table->string('selfie_photo_path')->nullable();
        });
    }
};