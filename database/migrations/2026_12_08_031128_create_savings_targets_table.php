<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('savings_targets', function (Blueprint $table) {
            $table->id();

            // Pemilik target
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Informasi target
            $table->string('name', 150);
            $table->text('description')->nullable();

            $table->decimal('target_amount', 18, 2);

            $table->date('start_date');
            $table->date('target_date')->nullable();

            // Jenis pengelolaan saldo
            $table->string('savings_type', 20);

            // Rekening yang terhubung (khusus account_linked)
            $table->foreignId('linked_account_id')
                ->nullable()
                ->constrained('accounts')
                ->restrictOnDelete();

            // Status target
            $table->string('status', 20)
                ->default('active');

            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Index
            $table->index(
                ['user_id', 'status'],
                'idx_savings_targets_user_status'
            );

            $table->index(
                ['user_id', 'savings_type'],
                'idx_savings_targets_user_type'
            );

            $table->index(
                'linked_account_id',
                'idx_savings_targets_linked_account'
            );
        });

        // CHECK constraints - MySQL 8.x
        DB::statement("
            ALTER TABLE savings_targets
            ADD CONSTRAINT chk_savings_targets_amount
            CHECK (target_amount > 0)
        ");

        DB::statement("
            ALTER TABLE savings_targets
            ADD CONSTRAINT chk_savings_targets_type
            CHECK (
                savings_type IN ('virtual', 'account_linked')
            )
        ");

        DB::statement("
            ALTER TABLE savings_targets
            ADD CONSTRAINT chk_savings_targets_status
            CHECK (
                status IN ('active', 'completed', 'cancelled')
            )
        ");

        DB::statement("
            ALTER TABLE savings_targets
            ADD CONSTRAINT chk_savings_targets_account
            CHECK (
                (
                    savings_type = 'virtual'
                    AND linked_account_id IS NULL
                )
                OR
                (
                    savings_type = 'account_linked'
                    AND linked_account_id IS NOT NULL
                )
            )
        ");

        DB::statement("
            ALTER TABLE savings_targets
            ADD CONSTRAINT chk_savings_targets_dates
            CHECK (
                target_date IS NULL
                OR target_date >= start_date
            )
        ");
    }

    public function down(): void
    {
        Schema::dropIfExists('savings_targets');
    }
};
