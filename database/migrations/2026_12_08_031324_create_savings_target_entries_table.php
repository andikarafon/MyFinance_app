<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('savings_target_entries', function (Blueprint $table) {
            $table->id();

            // Relasi ke master Savings Target
            $table->foreignId('savings_target_id')
                ->constrained('savings_targets')
                ->restrictOnDelete();

            // Tanggal aktivitas
            $table->date('entry_date');

            // Jenis aktivitas
            $table->string('entry_type', 20);

            // Arah saldo: in / out
            $table->string('direction', 10);

            // Nominal aktivitas
            $table->decimal('amount', 18, 2);

            // Sumber aktivitas
            $table->string('source_type', 20);

            // Keterangan
            $table->string('description', 255)->nullable();

            // Referensi entry yang dibalik
            $table->foreignId('reverses_entry_id')
                ->nullable()
                ->constrained('savings_target_entries')
                ->restrictOnDelete();

            // User yang membuat aktivitas
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            // Index
            $table->index(
                ['savings_target_id', 'entry_date', 'id'],
                'idx_savings_entries_target_date'
            );

            $table->index(
                ['savings_target_id', 'entry_type'],
                'idx_savings_entries_target_type'
            );

            // Satu entry hanya boleh dibalik satu kali
            $table->unique(
                'reverses_entry_id',
                'uq_savings_entries_reversal'
            );
        });

        // CHECK: nominal harus positif
        DB::statement("
            ALTER TABLE savings_target_entries
            ADD CONSTRAINT chk_savings_entries_amount
            CHECK (amount > 0)
        ");

        // CHECK: jenis aktivitas
        DB::statement("
            ALTER TABLE savings_target_entries
            ADD CONSTRAINT chk_savings_entries_type
            CHECK (
                entry_type IN (
                    'contribution',
                    'withdrawal',
                    'adjustment',
                    'reversal'
                )
            )
        ");

        // CHECK: arah saldo
        DB::statement("
            ALTER TABLE savings_target_entries
            ADD CONSTRAINT chk_savings_entries_direction
            CHECK (
                direction IN ('in', 'out')
            )
        ");

        // CHECK: sumber aktivitas
        DB::statement("
            ALTER TABLE savings_target_entries
            ADD CONSTRAINT chk_savings_entries_source
            CHECK (
                source_type IN (
                    'manual',
                    'transfer',
                    'adjustment',
                    'reversal'
                )
            )
        ");

        // CHECK: konsistensi entry reversal
        DB::statement("
            ALTER TABLE savings_target_entries
            ADD CONSTRAINT chk_savings_entries_reversal
            CHECK (
                (
                    entry_type = 'reversal'
                    AND source_type = 'reversal'
                    AND reverses_entry_id IS NOT NULL
                )
                OR
                (
                    entry_type <> 'reversal'
                    AND source_type <> 'reversal'
                    AND reverses_entry_id IS NULL
                )
            )
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('savings_target_entries');
    }
};
