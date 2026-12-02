<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DebtRow extends Model
{
    protected $table = 'debt_rows';

    protected $fillable = ['lender', 'balance', 'rate', 'next_pay', 'note'];

    protected $casts = ['balance' => 'decimal:2', 'rate' => 'decimal:2', 'next_pay' => 'date'];
}
