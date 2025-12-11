<?php

namespace App\Http\Controllers;

use App\Models\SavingTransaction;
use App\Exports\GoalTransactionExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

use App\Models\SavingGoal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SavingTransactionController extends Controller
{
    public function store(Request $request, $goalId)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1|max:1000000000000',
            'transaction_date' => 'required|date',
            'note' => 'nullable|string'
        ]);

        $goal = SavingGoal::where('id', $goalId)->where('user_id', Auth::id())->firstOrFail();

        SavingTransaction::create([
            'goal_id' => $goal->id,
            'user_id' => Auth::id(),
            'amount' => $request->amount,
            'transaction_date' => $request->transaction_date,
            'note' => $request->note,
        ]);


        return redirect()->back()->with('success', 'Setoran berhasil ditambahkan.');

    }

public function savingUpdate($goalId)
{
    $goal = SavingGoal::where('id', $goalId)->where('user_id', Auth::id())->with('transactions')->firstOrFail();

    // Total setoran
    $totalDeposits = $goal->transactions->sum('amount');

    // Progress
    $progress = $goal->target_amount > 0 ? ($totalDeposits / $goal->target_amount) * 100 : 0;
    $progress = min($progress, 100);

    // Setoran rencana user
    $planValue = $goal->plan_amount;

    // Total transaksi yg dibutuhkan
    $totalTransactionsNeeded = ceil($goal->target_amount / $goal->plan_amount);

    // Transaksi penuh yg sudah terlewati
    $transactionsDone = floor($totalDeposits / $goal->plan_amount);

    // Sisa transaksi
    $transactionsLeft = max($totalTransactionsNeeded - $transactionsDone, 0);

    // Perkiraan target berdasarkan transaksi
    $targetDate = now();
    if ($goal->target_plan == 'harian') {
        $targetDate = now()->addDays($transactionsLeft);
    } elseif ($goal->target_plan == 'mingguan') {
        $targetDate = now()->addWeeks($transactionsLeft);
    } elseif ($goal->target_plan == 'bulanan') {
        $targetDate = now()->addMonths($transactionsLeft);
    }

    return view('savingGoals.savingUpdate', compact(
        'goal',
        'totalDeposits',
        'progress',
        'planValue',
        'totalTransactionsNeeded',
        'transactionsDone',
        'transactionsLeft',
        'targetDate'
    ));
}

    public function export($goalId)
    {
        // Pastikan goal ada
        $goal = SavingGoal::findOrFail($goalId);

        // Download file Excel
        return Excel::download(
            new GoalTransactionExport($goal->id),
            'transaksi_goal_'.$goal->id.'.xlsx'
        );
    }

 public function chart($goalId)
{
    $goal = SavingGoal::with('transactions')
        ->where('id', $goalId)
        ->where('user_id', Auth::id())
        ->firstOrFail();

    return view('savingGoals.chart', compact('goal'));
}

public function pdf($goalId)
{
    $goal = SavingGoal::with('transactions')
        ->where('id', $goalId)
        ->where('user_id', Auth::id())
        ->firstOrFail();

    $pdf = Pdf::loadView('savingGoals.pdf', compact('goal'));
    return $pdf->download('transaksi_goal_'.$goal->id.'.pdf');
}



}
