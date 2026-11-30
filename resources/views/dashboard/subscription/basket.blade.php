@php
use Carbon\Carbon;
$ExamTotal = "0";
$TotalDiscount = "0";
$PassLoopCount = "0";
$PassExamName = "-";
$User = DB::table('users')->select('u_fname','u_lname','email')->where('id', $u_id)->get();
$PassUserFName = $User->first()->u_fname;
$PassUserLName = $User->first()->u_lname;
$PassUserEmail = $User->first()->email;
@endphp
@extends('dashboard.layoutDashboard')
@section('examhistory')
@include('messages')
    <section class="content-panel">
        <div class="title-row">
            <div>
                <span class="title-kicker">Subscription</span>
                <h1>My Basket</h1>
                <p class="title-subtitle">Prepare with structure, revise with purpose, and track every step of your exam journey.</p>
            </div>
            <div class="db-actions"></div>
        </div>
        @if($Baskets->count() == 0)
            <div class="alert alert-info" role="alert" style="margin-top: 15px;"> 
                Your basket is empty. Please add items to your basket before proceeding to checkout.
            </div>
        @else
            <div class="alert alert-info" role="alert" style="margin-top: 15px;">
                You have {{$Baskets->count()}} item(s) in your basket. Please review your items before proceeding to checkout.
            </div>
            <div class="card-body">
                <div  style="margin-top: 20px;">
                    <form name="" action="{{ route('basketaddcoupon') }}" method="post">
                    @csrf
                    <table class='table table-bordered'>
                        <tbody>
                            <tr class='danger'>
                                <th class='text-center' style='width: 60px;'></th>
                                <th class='text-center' style='width: 60px;'>Sr.#</th>
                                <th>Description</th>
                                <th class='text-center'>Scribe For</th>
                                <th class='text-center' style='width: 130px;'>Price</th>
                                <th class='text-center' style='width: 180px;'>Total</th>
                            </tr>
                            @foreach ($BasketsDatas as $BasketsData)
                                <?php
                                    $BasketID = $BasketsData->bad_ba_id;
                                    $Exams = DB::table('exams')->select('e_name','e_price1y')->where('e_id', $BasketsData->bad_e_id)->get();
                                    if($loop->index == 0) $PassLoopCount = $loop->count;
                                    if($loop->count == 1)
                                        $PassExamName = $Exams->first()->e_name;
                                    else
                                        $PassExamName = "Medexhub Exams";
                                ?>
                                <tr class='normal' >
                                    <td class='text-center text-danger' ><a href="/basketremoveitem/{{ $BasketsData->bad_id }}" class='text-danger'  title='remove' ><svg xmlns="http://www.w3.org/2000/svg" height="20" width="20" viewBox="0 0 512 512"><!--!Font Awesome Free v5.15.4 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2026 Fonticons, Inc.--><path fill="rgb(189, 35, 42)" d="M256 8C119 8 8 119 8 256s111 248 248 248 248-111 248-248S393 8 256 8zm121.6 313.1c4.7 4.7 4.7 12.3 0 17L338 377.6c-4.7 4.7-12.3 4.7-17 0L256 312l-65.1 65.6c-4.7 4.7-12.3 4.7-17 0L134.4 338c-4.7-4.7-4.7-12.3 0-17l65.6-65-65.6-65.1c-4.7-4.7-4.7-12.3 0-17l39.6-39.6c4.7-4.7 12.3-4.7 17 0l65 65.7 65.1-65.6c4.7-4.7 12.3-4.7 17 0l39.6 39.6c4.7 4.7 4.7 12.3 0 17L312 256l65.6 65.1z"/></svg></a></td>
                                    <td class='text-center'>{{ $loop->iteration }}</td>
                                    <td><strong>Exam : </strong>{{ $Exams->first()->e_name }}</td>
                                    <td class='text-center' style='width: 130px;'>
                                        @php
                                            $Exams2 = DB::table('exams')->select('e_price3m','e_price6m','e_price1y')->where('e_id', $BasketsData->bad_e_id)->get();
                                            if($BasketsData->bad_for == 3) $ExamPrice = $Exams2->first()->e_price3m / 100;
                                            if($BasketsData->bad_for == 6) $ExamPrice = $Exams2->first()->e_price6m / 100;
                                            if($BasketsData->bad_for == 12) $ExamPrice = $Exams2->first()->e_price1y / 100;
                                            if($BasketsData->bad_discount == '00')
                                                {
                                                    $ExamTotal = $ExamTotal + $ExamPrice;
                                                }
                                            else
                                                {
                                                    $ExamTotal = $ExamTotal + $BasketsData->bad_discount / 100;
                                                    $A = $BasketsData->bad_price - $BasketsData->bad_discount / 100;
                                                    $TotalDiscount = $TotalDiscount + $A;
                                                }
                                        @endphp
                                        <select name='TextGender' class='form-control' onchange='if(this.value) { window.location.href = this.value; }'>
                                            <option  value="{{ route('basketupdateitem', ['for' => 3 , 'bad_id' => $BasketsData->bad_id]) }}" @selected($BasketsData->bad_for == 3)>3 Months</option>
                                            <option  value="{{ route('basketupdateitem', ['for' => 6, 'bad_id' => $BasketsData->bad_id]) }}" @selected($BasketsData->bad_for == 6)>6 Months</option>
                                            <option  value="{{ route('basketupdateitem', ['for' => 12, 'bad_id' => $BasketsData->bad_id]) }}" @selected($BasketsData->bad_for == 12)>1 Year</option>
                                        </select>
                                    </td>
                                    @if($BasketsData->bad_discount == '00')
                                        <td class='text-center'>{{ number_format($ExamPrice, 2, '.', '')}}</td>
                                        <td class='text-center'>{{ number_format($ExamPrice, 2, '.', '')}}</td>
                                    @else
                                        <td class='text-center'><s>{{ number_format($ExamPrice, 2, '.', '')}}</s><br>{{ number_format($BasketsData->bad_discount / 100, 2, '.', '')}}</td>
                                        <td class='text-center'>{{ number_format($BasketsData->bad_discount / 100, 2, '.', '')}}</td>
                                    @endif
                                </tr>
                            @endforeach
                            
                            <tr class='info'>
                                <th colspan='5' class='text-right pr-5'>Sub Total</th>
                                <th class='text-center'>{{ number_format($ExamTotal, 2, '.', '')}}</th>
                            </tr>
                            <tr class='normal'>
                                <th colspan='4' class='text-left pr-5'>Enter discount code :- <input type='text' class='form-control'size='5'  name='TextDiscount' value='' placeholder='Enter Code'   style='width: 150px;display:inline;' /> <input type="submit" class='btn btn-light btn-sm' style='font-size: 12px; padding: 4px 8px !important;height: 20px !important;' name="submit" value="Add Coupon"/> <span class='text-right'>&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;</span></th>
                                <th class='text-right pr-5'>Discount</th>
                                <th class='text-center text-dark text-opacity-25'>$ {{ number_format($TotalDiscount, 2, '.', '')}} AUD</th>
                            </tr>
                            <tr class='danger'>
                                <th colspan='5' class='text-right pr-5'>Total</th>
                                <th class='text-center'>$ {{ number_format($ExamTotal, 2, '.', '')}} AUD</th>
                            </tr>
                        </tbody>
                    </table>    
                    </form>    
                    <div style='text-align:center;'>
                        @if ($errors->has('paypal'))
                            <div class="alert alert-danger">
                                {{ $errors->first('paypal') }}
                            </div>
                        @endif
                        <?php
                        $YouPayAmount = $ExamTotal * 100;
                        $YouPayAmount = 200;
                        $PurchaseType = "1";
                        ?>
                        <form action="{{ route('paypal.pay') }}" method="POST">
                            @csrf
                            <input type="hidden" name="InvoiceId" value="2"> 
                            <input type="hidden" name="basketId" value="{{$BasketID}}"> 
                            <input type="hidden" name="PurchaseType" value="{{$PurchaseType}}"> 
                            <input type="hidden" name="AmountPayable" value="{{$YouPayAmount}}"> 
                            <button type="submit" class="btn btn-primary w-100"> Pay securely with PayPal</button>
                        </form>






                        <form class="paypal" action="{{ route('basketdummypay') }}" method="post" >
                            @csrf
                            <input type="hidden" name="cmd" value="_xclick" />
                            <input type="hidden" name="no_note" value="1" />
                            <input type="hidden" name="lc" value="AU" />
                            <input type="hidden" name="currency_code" value="AUD" />
                            <input type="hidden" name="bn" value="PP-BuyNowBF:btn_buynow_LG.gif:NonHostedGuest" />                    
                            <input type="hidden" name="custom" value="{{$u_id}}" / >
                            <input type="hidden" name="paypal_my_proname" value="{{$PassExamName}}" / >
                            <input type="hidden" name="paypal_my_TotalPrice" value="{{$ExamTotal}}" / >                    
                            <input type="hidden" name="first_name" value="{{$PassUserFName}}"  />
                            <input type="hidden" name="last_name" value="{{$PassUserLName}}"  />
                            <input type="hidden" name="payer_email" value="{{$PassUserEmail}}"  />
                            <input type="hidden" name="item_number" value="{{$PassLoopCount}}" / > 
                            <input type="submit" class='btn btn-success checkout-button' name="submit" value="Checkout Dummy"/>
                        </form>
                        


                        <form class="paypal" action="../payments/paypal/payments.php" method="post" id="paypal_form" target="_blank">
                            <input type="hidden" name="cmd" value="_xclick" />
                            <input type="hidden" name="no_note" value="1" />
                            <input type="hidden" name="lc" value="AU" />
                            <input type="hidden" name="currency_code" value="AUD" />
                            <input type="hidden" name="bn" value="PP-BuyNowBF:btn_buynow_LG.gif:NonHostedGuest" />                    
                            <input type="hidden" name="custom" value="2" / >
                            <input type="hidden" name="paypal_my_proname" value="isim Subscription" / >
                            <input type="hidden" name="paypal_my_TotalPrice" value="2994" / >                    
                            <input type="hidden" name="first_name" value="Ahsan"  />
                            <input type="hidden" name="last_name" value="Ihsan"  />
                            <input type="hidden" name="payer_email" value="ahsonihsan@gmail.com"  />
                            <input type="hidden" name="item_number" value="1" / > 
                            <input type="hidden" name="my_session_id" value="3b717afaaa82147fa8bc1a78b9a6edf9" / > 
                            <input type="hidden" name="option_selection1" value="6777">
                            <input type="submit" class='btn btn-success checkout-button' name="submit" value="Checkout"/>
                        </form>
                        <img src='../theme_files/images/payment_logo.png' width='525'/>
                    </div>
                </div>
            </div>
        @endif
    </section>
    







  
@endsection





    
    