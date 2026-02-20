<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('order_type'); // 'table' o 'pickup' (en inglés mejor)
            $table->foreignId('table_id')->nullable()->constrained();
            $table->date('reservation_date')->nullable();
            $table->string('reservation_time')->nullable();
            $table->decimal('total', 10, 2);
            $table->string('payment_status')->default('pending'); // Para saber si ya pagó
            $table->string('status')->default('validating'); // 'validating', 'preparing', 'ready', 'delivered'
            $table->integer('estimated_time')->nullable(); 
            $table->string('receipt_path')->nullable(); // La ruta de la foto del Yape
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('orders');
    }
};