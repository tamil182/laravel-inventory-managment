<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('stock_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->string('alert_type', 100);
            $table->text('message');
            $table->enum('status', ['active', 'resolved'])->default('active');
            $table->timestamps();
            $table->unique(['product_id', 'alert_type']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('stock_alerts');
    }
};
