<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('savings_target_transfer_allocations', function (Blueprint $table) {
            $table->id();

            // Relasi ke ledger Savings Target
            $table->foreignId('savings_target_entry_id')
                ->constrained(
                    'savings_target_entries',
                    'id',
                    'fk_stta_entry'
                )
                ->restrictOnDelete();

            // Relasi ke transaksi Transfer existing
            $table->foreignId('transaction_id')
                ->constrained(
                    'transactions',
                    'id',
                    'fk_stta_transaction'
                )
                ->restrictOnDelete();

            // Nominal yang dialokasikan ke target
            $table->decimal('allocated_amount', 18, 2);

            $table->timestamps();

            // Satu entry hanya boleh mempunyai satu alokasi
            $table->unique(
                'savings_target_entry_id',
                'uq_savings_transfer_entry'
            );

            // Satu transaksi Transfer dapat dialokasikan ke beberapa target
            $table->index(
                'transaction_id',
                'idx_savings_transfer_transaction'
            );
        });

        // CHECK: nominal alokasi harus positif
        DB::statement("
            ALTER TABLE savings_target_transfer_allocations
            ADD CONSTRAINT chk_savings_transfer_allocated_amount
            CHECK (allocated_amount > 0)
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('savings_target_transfer_allocations');
    }
};
