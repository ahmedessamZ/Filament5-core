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
            $table->dropUnique('users_email_unique');
            $table->dropColumn('deleted_at');
            $table->softDeletes();
            $table->unique(['phone', 'phone_code', 'deleted_at'], 'unique_phone_with_code_and_deleted_at');
            $table->unique(['email', 'deleted_at'], 'unique_email_with_deleted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('unique_phone_with_code_and_deleted_at');
            $table->dropUnique('unique_email_with_deleted_at');
            $table->dropSoftDeletes();
            $table->timestamp('deleted_at')->nullable();
            $table->string('email')->unique()->nullable()->change();
        });
    }
};
