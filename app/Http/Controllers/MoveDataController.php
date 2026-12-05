<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\subscribe;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class MoveDataController extends Controller
{
    public function movedata()
    {
        ini_set('max_execution_time', 2100);
        set_time_limit(2100);



        $Paymests = DB::table('payments_db')->orderBy('pay_id', 'asc')->get();
        foreach ($Paymests as $Payment) {
            $PaidAmount = $Payment->pay_amount_pay * 100; // Convert to minor units (cents)
            $PayPalOrderID = $Payment->pay_paypal_payment_id;
            if (DB::table('payments')->where('paypal_capture_id', $PayPalOrderID)->exists()) 
                {
                    $NewOrderID = 'Old Data_' . $Payment->pay_id;
                    $NewcaptureID = $PayPalOrderID . '_duplicate_' . $Payment->pay_id;
                } 
            else
                {
                    $NewOrderID = 'Old Data_' . $Payment->pay_id;
                    $NewcaptureID = $PayPalOrderID;
                }
            DB::table('payments')->insert([
                        'pay_u_id' => $Payment->pay_user_id,
                        'pay_in_id' => '1',
                        'pay_ba_id' => '1',
                        'paypal_order_id' => $NewOrderID,
                        'paypal_capture_id' => $NewcaptureID,
                        'pay_description' => 'Move Old Data',
                        'pay_amount_minor' => $PaidAmount,
                        'pay_currency' => 'AUD',
                        'status' => 'completed_old',
                        'paid_at' => Carbon::parse($Payment->pay_date),
                        'created_at' => Carbon::parse($Payment->pay_date),
                        'updated_at' => Carbon::now(),
                ]);
        }
        echo "Data moved successfully!";
    }
}

