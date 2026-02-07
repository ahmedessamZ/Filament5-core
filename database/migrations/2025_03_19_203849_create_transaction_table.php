<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use \App\Enum\TransactionStatus;

class CreateTransactionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->noActionOnDelete();
            $table->string('merchant_reference')->nullable()->comment('Unique reference from merchant');
            $table->decimal('amount', 10);
            $table->string('currency')->default(config("services.myfatoorah.currency", "KWD"));
            $table->string('payment_method')->nullable(); // Credit Card, PayPal, etc.
            $table->enum('status', [TransactionStatus::PENDING->value, TransactionStatus::PAID->value, TransactionStatus::FAILED->value, TransactionStatus::REFUNDED->value, TransactionStatus::CANCELLED->value])->default(TransactionStatus::PENDING->value);
            $table->timestamp('paid_at')->nullable(); // Set when payment succeeds
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('transactions');
    }
}
