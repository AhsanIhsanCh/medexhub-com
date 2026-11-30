<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Baskets;
use App\Models\BasketsData;
use App\Models\Invoice;
use App\Models\InvoiceData;
use App\Models\Subscribes;
use App\Services\PayPalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PayPalController extends Controller
{
    public function checkout()
    {
        return view('payments.checkout');
    }
    public function pay(Request $request, PayPalService $paypal)
    {
        // Demo price. In production, retrieve this
        // from your database rather than the browser.
        $amountMinor = $request->input('AmountPayable');
        $currency = config('services.paypal.currency');
        $payment = Payment::create([
            'pay_u_id' => auth()->id(),
            'pay_in_id' => $request->input('InvoiceId'),
            'pay_ba_id' => $request->input('basketId'),
            'pay_amount_minor' => $amountMinor,
            'pay_description' => 'MedexHub Exam Access',
            'pay_currency' => $currency,
            'status' => 'pending',
        ]);

        try {
            $order = $paypal->createOrder(
                number_format($amountMinor / 100, 2, '.', ''),
                $currency,
                'payment-' . $payment->id
            );

            $payment->update([
                'paypal_order_id' => $order['id'],
                'status' => 'created',
            ]);

            $approvalUrl = collect($order['links'] ?? [])
                ->first(fn ($link) =>
                    in_array(
                        $link['rel'] ?? '',
                        ['payer-action', 'approve'],
                        true
                    )
                )['href'] ?? null;

            if (!$approvalUrl) {
                throw new \RuntimeException(
                    'PayPal approval URL missing.'
                );
            }

            return redirect()->away($approvalUrl);

        } catch (\Throwable $e) {
            report($e);

            $payment->update(['status' => 'failed']);

            return back()->withErrors([
                'paypal' => 'Unable to initialise payment.',
            ]);
        }
    }

    public function success(
        Request $request,
        PayPalService $paypal
    ) {
        $request->validate([
            'token' => ['required', 'string', 'max:255'],
        ]);

        $orderId = $request->query('token');

        $payment = Payment::where('paypal_order_id', $orderId)
            ->where('pay_u_id', auth()->id())
            ->firstOrFail();

        if ($payment->status === 'completed') {
            return view('payments.success');
        }

        try {
            // Confirm approval and transaction identity.
            $order = $paypal->getOrder($orderId);

            if (($order['status'] ?? null) !== 'APPROVED') {
                return redirect()->route('paypal.checkout')
                    ->withErrors([
                        'paypal' => 'Payment not yet approved.',
                    ]);
            }

            $unit = $order['purchase_units'][0] ?? [];

            if (($unit['reference_id'] ?? null)
                    !== 'payment-' . $payment->id) {
                throw new \RuntimeException(
                    'Order reference mismatch.'
                );
            }

            $amount = number_format($payment->pay_amount_minor / 100,2,'.','');

            if (($unit['amount']['value'] ?? null) !== $amount
                || ($unit['amount']['currency_code'] ?? null)
                    !== $payment->pay_currency) {
                throw new \RuntimeException(
                    'Payment amount or currency mismatch.'
                );
            }

            $result = $paypal->captureOrder(
                $orderId,
                'capture-payment-' . $payment->id
            );

            $capture = $result['purchase_units'][0]
                ['payments']['captures'][0] ?? [];

            if (($result['status'] ?? null) !== 'COMPLETED'
                || ($capture['status'] ?? null) !== 'COMPLETED'
                || empty($capture['id'])
                || ($capture['amount']['value'] ?? null) !== $amount
                || ($capture['amount']['currency_code'] ?? null)
                    !== $payment->pay_currency) {
                throw new \RuntimeException(
                    'Payment capture not confirmed.'
                );
            }

            DB::transaction(function () use (
                $payment,
                $capture
            ) {
                $locked = Payment::whereKey($payment->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($locked->status !== 'completed') {
                    $locked->update([
                        'paypal_capture_id' => $capture['id'],
                        'status' => 'completed',
                        'paid_at' => now(),
                    ]);
                    $NetTotal ="0";
                    $NetDiscount ="0";
                    $InvoiceTotal = "0";
                    $InvoiceDiscount = "0";
                    $PayOrderID = $locked->paypal_order_id;
                    $PayCaptureID = $locked->paypal_capture_id;
                    $PayAmountMinor = $locked->pay_amount_minor;
                    $PayBasketID = $locked->pay_ba_id;
                    $Invoice = Invoice::create([
                        'in_u_id' => auth()->id(),
                        'in_paypal_order_id' => $PayOrderID,
                        'in_paypal_capture_id' => $PayCaptureID,
                        'in_amount_minor' => $PayAmountMinor,
                        'in_remarks' => 'PayPal payment',
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ]);
                    $LastInvoiceid = $Invoice->in_id;
                    $BasketsDatas = BasketsData::where([['bad_ba_id', $PayBasketID], ['bad_status', '0']])->get();
                    foreach ($BasketsDatas as $BasketsData)
                        {
                            $InvoiceTotal = $InvoiceTotal + $BasketsData->bad_price;
                            $InvoiceDiscount = $InvoiceDiscount + $BasketsData->bad_discount;
                            $AmountPaid = $BasketsData->bad_price - $BasketsData->bad_discount;
                            $NetTotal = $NetTotal + $BasketsData->bad_price;
                            $NetDiscount = $NetDiscount + $TotalDiscount;
                            $InvoiceData = InvoiceData::insertGetId([
                                'ind_in_id' => $LastInvoiceid,
                                'ind_e_id' => $BasketsData->bad_e_id,
                                'ind_for' => $BasketsData->bad_for,
                                'ind_total_amount' => $BasketsData->bad_price,
                                'ind_amount_minor' => $AmountPaid,
                                'ind_discount' => $BasketsData->bad_discount,
                                'ind_coup_id' => $BasketsData->bad_coup_id,
                                'ind_buy_type' => $BasketsData->bad_buy_type,
                                'created_at' => Carbon::now(),
                                'updated_at' => Carbon::now(),
                            ]);
                            $LastInvoiceDataid = $InvoiceData->ind_id;
                            $dataExists = Subscribes::where('su_e_id', $BasketsData->bad_e_id)->where('su_u_id', auth()->id())->first();
                            if ($dataExists)
                                {
                                    $InvoiseIds = $dataExists->su_in_ids.','.$LastInvoiceid;
                                    $ExpDate = '';
                                    $ForMonths = $BasketsData->bad_for;
                                    if ($dataExists->su_expdate < now()) 
                                        {
                                            if($ForMonths == 3) $ExpDate = date("Y-m-d H:i:s", strtotime("+3 months"));
                                            if($ForMonths == 6) $ExpDate = date("Y-m-d H:i:s", strtotime("+6 months"));
                                            if($ForMonths == 12) $ExpDate = date("Y-m-d H:i:s", strtotime("+12 months"));
                                        }
                                    else
                                        {
                                            if($ForMonths == 3) $ExpDate = date("Y-m-d H:i:s", strtotime('+3 months', strtotime($dataExists->su_expdate)));
                                            if($ForMonths == 6) $ExpDate = date("Y-m-d H:i:s", strtotime('+6 months', strtotime($dataExists->su_expdate)));
                                            if($ForMonths == 12) $ExpDate = date("Y-m-d H:i:s", strtotime('+12 months', strtotime($dataExists->su_expdate)));
                                        }
                                     $dataExists->update(['su_for' => $ForMonths,'su_in_ids' => $InvoiseIds,'su_expdate' => $ExpDate,'updated_at' => Carbon::now(),]);
                                     InvoiceData::where('ind_id', $LastInvoiceDataid)->update(['ind_buy_type' => 2]);
                                }
                            else
                                {
                                    $ExpDate = '';
                                    $InvoiseIds = $LastInvoiceid;
                                    $ForMonths = $BasketsData->bad_for;
                                    if($ForMonths == 3) $ExpDate = date("Y-m-d H:i:s", strtotime("+3 months"));
                                    if($ForMonths == 6) $ExpDate = date("Y-m-d H:i:s", strtotime("+6 months"));
                                    if($ForMonths == 12) $ExpDate = date("Y-m-d H:i:s", strtotime("+12 months"));
                                    Subscribes::create([
                                        'su_e_id' => $BasketsData->bad_e_id,
                                        'su_u_id' => auth()->id(),
                                        'su_in_ids' => $InvoiseIds,
                                        'su_for' => $ForMonths,
                                        'su_jiondate' => Carbon::now(),
                                        'su_expdate' => $ExpDate,
                                        'created_at' => Carbon::now(),
                                        'updated_at' => Carbon::now(),
                                    ]);
                                }
                            BasketsData::where('bad_id', $BasketsData->bad_id)->update(['bad_status' => 1, 'updated_at' => Carbon::now()]);
                        }
                    Invoice::where('in_id', $LastInvoiceid)->update(['in_discount' => $InvoiceDiscount, 'in_total_amount' => $InvoiceTotal, 'updated_at' => Carbon::now()]);
                    Baskets::where('ba_id', $PayBasketID)->update(['ba_status' => 1, 'updated_at' => Carbon::now()]);
                    // Grant purchased exam/course access here.
                    // This must be idempotent.
                }
            });

            return view('payments.success');

        } catch (\Throwable $e) {
            report($e);

            // Do not mark the payment failed here.
            // Capture may have succeeded before a timeout.

            return redirect()->route('paypal.checkout')
                ->withErrors([
                    'paypal' =>
                        'Payment confirmation is pending. '
                        . 'Please contact support before retrying.',
                ]);
        }
    }

    public function cancel()
    {
        return view('payments.cancel');
    }
}