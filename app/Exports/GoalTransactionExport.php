<?php

namespace App\Exports;

use App\Models\SavingTransaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class GoalTransactionExport implements FromCollection, WithHeadings
{
    protected $goalId;

    public function __construct($goalId)
    {
        $this->goalId = $goalId;
    }

public function collection()
{
    return SavingTransaction::with('goal')
        ->where('goal_id', $this->goalId)
        ->get()
        ->map(function ($transaction, $index) { // $index otomatis 0,1,2,...
            return [
                'no' => $index + 1, // nomor urut mulai dari 1
                'nama' => $transaction->goal->title,
                'tanggal' => $transaction->transaction_date,
                'jumlah' => $transaction->amount,
                'catatan' => $transaction->note,
            ];
        });
}


    public function headings(): array
    {
        return [
            'no',
            'nama',
            'Tanggal',
            'Jumlah (Rp)',
            'Catatan'
        ];
    }
}
