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
        Schema::table('products', function (Blueprint $table) {
            $table->foreign(['category_id'], 'products_ibfk_1')->references(['id'])->on('categories')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['pokemon_set_id'], 'products_ibfk_2')->references(['id'])->on('pokemon_sets')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['product_type_id'], 'products_ibfk_3')->references(['id'])->on('product_types')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign('products_ibfk_1');
            $table->dropForeign('products_ibfk_2');
            $table->dropForeign('products_ibfk_3');
        });
    }
};
