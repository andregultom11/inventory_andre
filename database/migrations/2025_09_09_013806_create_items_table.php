<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   // database/migrations/xxxx_xx_xx_xxxxxx_create_items_table.php
public function up(): void
{
    Schema::create('items', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->text('description')->nullable();
        $table->integer('quantity');
        $table->decimal('price', 10, 2);
        
        // UBAH: Gunakan unsignedBigInteger tanpa foreign key constraint
        $table->unsignedBigInteger('category_id')->nullable();
        
        $table->string('supplier')->nullable();
        $table->date('purchase_date')->nullable();
        $table->string('location')->nullable();
        $table->string('barcode')->unique()->nullable();
        $table->integer('min_stock')->default(0);
        $table->boolean('status')->default(true);
        $table->timestamps();
        $table->softDeletes();
    });
}

// Buat migration BARU untuk menambahkan foreign key
// Jalankan: php artisan make:migration add_foreign_key_to_items_table

public function down(): void
{
    Schema::table('items', function (Blueprint $table) {
        $table->dropForeign(['category_id']);
    });
    
    Schema::dropIfExists('items');
}};
