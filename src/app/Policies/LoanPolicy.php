<?php

namespace App\Policies;

use App\Models\Loan;
use App\Models\User;

class LoanPolicy
{
    // 貸し出しを書き換えられる（返す・延長する）のは、借りた本人だけ
    public function update(User $user, Loan $loan): bool
    {
        return $user->id == $loan->user_id;
    }
}
