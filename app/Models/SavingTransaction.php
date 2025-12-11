<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SavingTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'goal_id',
        'user_id',
        'amount',
        'transaction_date',
        'note',
    ];

    public function goal()
    {
        return $this->belongsTo(SavingGoal::class, 'goal_id');
    }


    public static function getTotalAmount($goalId)
    {
        return self::where('goal_id', $goalId)->sum('amount');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function savingGoal()
    {
        return $this->belongsTo(SavingGoal::class, 'saving_goal_id');
    }

}
