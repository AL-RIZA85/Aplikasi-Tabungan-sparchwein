<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SavingGoal extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category',
        'title',
        'description',
        'target_amount',
        'target_date',
        'poster',
        'target_plan',
        'plan_amount',
    ];

    // Relasi ke transaksi
    public function transactions()
    {
        return $this->hasMany(SavingTransaction::class, 'goal_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}


