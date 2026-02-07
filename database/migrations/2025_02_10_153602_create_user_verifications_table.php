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
        Schema::create('user_verifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId("user_id");
            $table->string("phone");
            $table->string("otp", 10);
            $table->string("token")->index();
            $table->enum("action", [\App\Enum\OtpActions::CHANGE_PHONE->value, \App\Enum\OtpActions::VERIFY_PHONE->value, \App\Enum\OtpActions::RESET_PASSWORD->value]);
            $table->timestamp("expired_at");
            $table->timestamps();

            $table->foreign("user_id")->on("users")->references("id")->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_verifications');
    }
};
