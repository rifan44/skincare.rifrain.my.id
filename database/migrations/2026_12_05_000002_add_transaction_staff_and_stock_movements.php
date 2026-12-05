<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->foreignId('processed_by')->nullable()->after('pay_amount')->constrained('users')->nullOnDelete();
            $table->string('processed_by_name')->nullable()->after('processed_by');
        });

        if (! Schema::hasTable('stock_movements')) {
            Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('product_name');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('user_name')->nullable();
            $table->string('movement_type', 30);
            $table->integer('quantity_change');
            $table->integer('stock_before');
            $table->integer('stock_after');
            $table->string('reference_type')->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->string('notes')->nullable();
            $table->timestamps();
            $table->index(['product_id', 'created_at']);
            $table->index(['movement_type', 'created_at']);
            $table->index(['reference_type', 'reference_id']);
            });
        }

        if (Schema::hasColumn('stock_movements', 'quantity_change')) {
            DB::table('products')
            ->select(['id', 'name', 'stock', 'created_at', 'updated_at'])
            ->where('stock', '>', 0)
            ->orderBy('id')
            ->chunk(500, function ($products): void {
                $now = now();
                $rows = $products->map(fn ($product) => [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'movement_type' => 'opening',
                    'quantity_change' => $product->stock,
                    'stock_before' => 0,
                    'stock_after' => $product->stock,
                    'reference_type' => 'migration_baseline',
                    'notes' => 'Saldo awal ketika pencatatan mutasi stok mulai digunakan',
                    'created_at' => $now,
                    'updated_at' => $now,
                ])->all();
                DB::table('stock_movements')->insert($rows);
                });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('processed_by');
            $table->dropColumn('processed_by_name');
        });
    }
};
