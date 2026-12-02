<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('debt_rows', function (Blueprint $table) {
            $table->id();
            $table->string('lender');
            $table->decimal('balance', 12, 2)->default(0);
            $table->decimal('rate', 12, 2)->default(0);
            $table->date('next_pay')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('debt_rows');
    }
};
