<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('products')->where('sku', '')->update(['sku' => null]);

        $duplicates = DB::table('products')
            ->select('sku')
            ->whereNotNull('sku')
            ->where('sku', '<>', '')
            ->groupBy('sku')
            ->havingRaw('COUNT(*) > 1')
            ->pluck('sku');

        if ($duplicates->isNotEmpty()) {
            throw new RuntimeException(
                'SKU duplikat harus dibereskan sebelum migrasi unique index: '.$duplicates->implode(', ')
            );
        }

        Schema::table('products', function (Blueprint $table) {
            $table->unique('sku', 'products_sku_unique');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique('products_sku_unique');
        });
    }
};
