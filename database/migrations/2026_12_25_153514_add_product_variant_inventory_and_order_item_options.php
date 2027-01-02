<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product_variants', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('name', 80);
            $table->decimal('price', 12, 2);
            $table->unsignedInteger('stock')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['product_id', 'name']);
        });

        Schema::table('order_items', function (Blueprint $table): void {
            $table->foreignId('product_variant_id')->nullable()->constrained()->nullOnDelete();
            $table->string('variant_name', 80)->nullable();
            $table->string('sugar_level', 20)->nullable();
            $table->text('order_note')->nullable();
        });

        $product = DB::table('products')->where('name', 'Matcha Mille Crepe')->first(['id', 'stock']);

        if ($product) {
            $timestamp = now();
            DB::table('product_variants')->insert([
                [
                    'product_id' => $product->id,
                    'name' => '1 Slice',
                    'price' => '58000.00',
                    'stock' => $product->stock,
                    'is_active' => true,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ],
                [
                    'product_id' => $product->id,
                    'name' => 'Whole Cake (6 inch)',
                    'price' => '390000.00',
                    'stock' => $product->stock,
                    'is_active' => true,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ],
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('product_variant_id');
            $table->dropColumn(['variant_name', 'sugar_level', 'order_note']);
        });

        Schema::dropIfExists('product_variants');
    }
};
