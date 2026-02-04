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
        Schema::create('simulations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable(); // kalau belum pakai auth, biarkan null
            $table->enum('item_type', ['KPR', 'Mobil', 'Motor', 'Laptop', 'Lainnya']);
            $table->string('item_name')->nullable();
            $table->decimal('price', 15, 2);
            $table->decimal('down_payment', 15, 2);
            $table->float('interest_rate'); // dalam persen
            $table->enum('interest_type', ['Flat', 'Efektif']);
            $table->integer('tenor_months');
            $table->decimal('monthly_payment', 15, 2);
            $table->decimal('total_interest', 15, 2);
            $table->decimal('total_payment', 15, 2);
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('simulations');
    }
};
