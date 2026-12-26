<?php
namespace App\Helpers;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

if (!function_exists('check_pop_balance')) {
    function check_pop_balance(int $pop_id)
    {

        $transaction = Branch_transaction::where('pop_id', $pop_id)
            ->selectRaw("
                SUM(CASE WHEN transaction_type NOT IN ('due_paid', 'return') THEN amount ELSE 0 END) as main_balance,
                SUM(CASE WHEN transaction_type = 'return' THEN amount ELSE 0 END) as returned_balance
            ")
            ->first();

        $main_balance     = $transaction->main_balance ?? 0;
        $returned_balance = $transaction->returned_balance ?? 0;

        $total_balance = $main_balance - $returned_balance;

        $_customer_recharge = Customer_recharge::where('pop_id', $pop_id)
            ->where('transaction_type', '!=', 'due_paid')
            ->sum('purchase_price');

        $total_day_wise_recharge = Day_recharge::where('pop_id', $pop_id)
            ->sum('total_amount');

        $total_customer_recharge = $_customer_recharge + $total_day_wise_recharge;
        $total_commission = Branch_commission::where('pop_id', $pop_id)->sum('commission_amount');

        $own_balance = ($total_balance +$total_commission) - $total_customer_recharge;

        $child_ids = Pop_branch::where('parent_id', $pop_id)->pluck('id')->toArray();

        $children_total = 0;
        foreach ($child_ids as $child_id) {
            if ($child_id == $pop_id) continue;

            $children_total += check_pop_balance($child_id);
        }

        $net = $own_balance - $children_total;

        $memo[$pop_id] = $net;
        return $net ?? 0;
    }
}
