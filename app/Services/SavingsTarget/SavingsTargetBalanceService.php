<?php

namespace App\Services\SavingsTarget;

use App\Models\SavingsTarget;
use Illuminate\Support\Facades\DB;

class SavingsTargetBalanceService
{
    /**
     * Menghitung saldo aktual Savings Target.
     *
     * Saldo = Total arah IN - Total arah OUT
     */
    public function getBalance(SavingsTarget $target): string
    {
        $balance = $target->entries()
            ->selectRaw("
                COALESCE(
                    SUM(
                        CASE
                            WHEN direction = 'in' THEN amount
                            WHEN direction = 'out' THEN -amount
                            ELSE 0
                        END
                    ), 0
                ) AS balance
            ")
            ->value('balance');

        return bcadd((string) $balance, '0', 2);
    }

    /**
     * Menghitung total seluruh kontribusi masuk.
     */
    public function getTotalContributions(SavingsTarget $target): string
    {
        $total = $target->entries()
            ->where('direction', 'in')
            ->sum('amount');

        return bcadd((string) $total, '0', 2);
    }

    /**
     * Menghitung total seluruh pengeluaran saldo.
     */
    public function getTotalWithdrawals(SavingsTarget $target): string
    {
        $total = $target->entries()
            ->where('direction', 'out')
            ->sum('amount');

        return bcadd((string) $total, '0', 2);
    }

    /**
     * Menghitung persentase pencapaian target.
     *
     * Persentase visual dibatasi maksimal 100%.
     */
    public function getProgress(SavingsTarget $target): string
    {
        $balance = $this->getBalance($target);
        $targetAmount = (string) $target->target_amount;

        if (bccomp($targetAmount, '0', 2) <= 0) {
            return '0.00';
        }

        $percentage = bcmul(
            bcdiv($balance, $targetAmount, 6),
            '100',
            2
        );

        if (bccomp($percentage, '100.00', 2) > 0) {
            return '100.00';
        }

        return $percentage;
    }

    /**
     * Mengambil ringkasan saldo Savings Target.
     */
    public function getSummary(SavingsTarget $target): array
    {
        $balance = $this->getBalance($target);
        $targetAmount = bcadd(
            (string) $target->target_amount,
            '0',
            2
        );

        return [
            'target_amount' => $targetAmount,
            'total_contributions' => $this->getTotalContributions($target),
            'total_withdrawals' => $this->getTotalWithdrawals($target),
            'current_balance' => $balance,
            'remaining_amount' => bccomp($targetAmount, $balance, 2) > 0
                ? bcsub($targetAmount, $balance, 2)
                : '0.00',
            'progress' => $this->getProgress($target),
            'is_completed' => bccomp($balance, $targetAmount, 2) >= 0,
        ];
    }
}
