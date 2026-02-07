<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransactionLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transaction_logs', function (Blueprint $table) {
            $table->id();
            $table->string('gateway')->default("myfatoorah")->comment('Payment gateway name');
            $table->string('merchant_reference')->nullable()->comment('Unique reference from merchant');
            $table->string('gateway_transaction_id')->nullable()->comment('Transaction ID from gateway');
            $table->string('type')->comment('Transaction type, e.g., refund or payment');
            $table->boolean('status')->comment('Transaction status, e.g., success or failed');
            $table->text('request_payload')->comment('Serialized request data');
            $table->text('response_payload')->comment('Serialized response data');
            $table->text('message')->nullable()->comment('Message or error details');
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
        Schema::dropIfExists('transaction_logs');
    }
}
