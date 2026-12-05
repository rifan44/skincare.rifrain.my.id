<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stock_movements', function (Blueprint $table): void {
            if (! Schema::hasColumn('stock_movements', 'product_name')) {
                $table->string('product_name')->nullable();
            } else {
                $table->string('product_name')->nullable()->change();
            }

            if (! Schema::hasColumn('stock_movements', 'user_name')) {
                $table->string('user_name')->nullable();
            }

            if (! Schema::hasColumn('stock_movements', 'quantity_change')) {
                $table->integer('quantity_change')->nullable();
            } else {
                $table->integer('quantity_change')->nullable()->change();
            }

            if (! Schema::hasColumn('stock_movements', 'stock_before')) {
                $table->integer('stock_before')->nullable();
            } else {
                $table->integer('stock_before')->nullable()->change();
            }

            if (! Schema::hasColumn('stock_movements', 'stock_after')) {
                $table->integer('stock_after')->nullable();
            } else {
                $table->integer('stock_after')->nullable()->change();
            }

            if (! Schema::hasColumn('stock_movements', 'quantity_in')) {
                $table->unsignedInteger('quantity_in')->default(0);
            }

            if (! Schema::hasColumn('stock_movements', 'quantity_out')) {
                $table->unsignedInteger('quantity_out')->default(0);
            }

            if (! Schema::hasColumn('stock_movements', 'balance_after')) {
                $table->integer('balance_after')->default(0);
            }

            if (! Schema::hasColumn('stock_movements', 'source_type')) {
                $table->string('source_type')->nullable();
            }

            if (! Schema::hasColumn('stock_movements', 'source_id')) {
                $table->unsignedBigInteger('source_id')->nullable();
            }

            if (! Schema::hasColumn('stock_movements', 'reference')) {
                $table->string('reference')->nullable();
            }
        });

        if (Schema::hasColumn('stock_movements', 'quantity_change')) {
            DB::table('stock_movements')->where('quantity_in', 0)->where('quantity_change', '>', 0)
                ->update(['quantity_in' => DB::raw('quantity_change')]);
            DB::table('stock_movements')->where('quantity_out', 0)->where('quantity_change', '<', 0)
                ->update(['quantity_out' => DB::raw('ABS(quantity_change)')]);
            DB::table('stock_movements')->where('balance_after', 0)->whereNotNull('stock_after')
                ->update(['balance_after' => DB::raw('stock_after')]);
        }

        if (Schema::hasColumn('stock_movements', 'reference_type')) {
            DB::table('stock_movements')->whereNull('source_type')->update(['source_type' => DB::raw('reference_type')]);
            DB::table('stock_movements')->whereNull('source_id')->update(['source_id' => DB::raw('reference_id')]);
        }
    }

    public function down(): void
    {
        // Keep both ledger formats intact during rollback; the compatibility columns may
        // contain inventory history written by either application version.
    }
};
