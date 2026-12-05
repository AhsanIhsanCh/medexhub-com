<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\subscribe;
use App\Models\Exams;
use App\Models\Questions;
use App\Models\QuestionsMCQ;
use App\Models\QuestionsEMQ;
use App\Models\QuestionsEMQGraph;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;


$Questions = Questions::where('q_id', $q_id)->first();

$QuestionID = $Questions->q_question_id ?? '0';








$QuestionsMCQ = QuestionsMCQ::where('mcq_id', $QuestionID)->first();


$QuestionExam = "";
$Parts = explode('.', $Questions->q_e_inner_level);
$Results = [];
while (!empty($Parts)) 
    {
        $Results[] = implode('.', $Parts);
        array_pop($Parts);
    }
foreach (array_reverse($Results) as $Key => $Result) 
    {
        $Exam = Exams::where('e_inner_level', $Result)->first();
        if ($Exam)
            {
                $ExamNames[] = $Exam->e_name;
            }
}
$QuestionExam = implode(' >> ', $ExamNames);
?>
<style>
:root {
    --ink: #173047;
    --primary: #147d70;
    --danger: #bc3f4b;
    --danger-dark: #9a353f;
}
.mainDataBox{font-size: 12px;position: fixed;top: 50%;left: 50%;transform: translate(-50%, -50%) scale(1);border-radius: 10px;background-color: white;width: 800px;min-height: 100px;max-height:600px;overflow-x: hidden;overflow-y: auto;z-index: 9900;max-width: 80%;padding: 20px;border: none;box-shadow: rgba(22, 31, 39, 0.42) 0px 60px 123px -25px, rgba(19, 26, 32, 0.08) 0px 35px 75px -35px;}
.patch-1290{width: 1200px;height:900px;}
.patch-1270{width: 1200px;height:700px;}
.patch-1165{width: 1100px;height:650px;}
.patch-1075{width: 1000px;height:750px;}
.patch-635{width: 600px;height:350px;}
.btn{border: 0;border-radius: 12px;min-height: 44px;padding: 0 18px;display: inline-flex;align-items: center;justify-content: center;gap: 9px;font-weight: 750;font-size: 14px;cursor: pointer;transition: transform .2s ease, box-shadow .2s ease, background .2s ease;}
.btn:hover{transform: translateY(-1px);}
.btn-sm{min-height: 38px; padding: 0 14px;}
.btn-logout{background: var(--danger);color: #fff;box-shadow: 0 8px 18px rgba(20,125,112,.22);}
.btn-logout:hover{background: var(--danger-dark); box-shadow: 0 12px 25px rgba(20,125,112,.28);}
.title-kicker{display: inline-flex;align-items: center;gap: 8px;color: var(--primary-dark);background: rgba(255,255,255,.78);border: 1px solid #cfeae5;padding: 7px 11px;border-radius: 999px;font-size: 12px;font-weight: 850;margin-bottom: 12px;}
.title-kicker::before{content: ""; width: 8px; height: 8px; background: var(--primary); border-radius: 50%; box-shadow: 0 0 0 4px rgba(20,125,112,.14);}
.title-subtitle{margin: 8px 0 0; color: var(--ink-soft); font-size: 14px; line-height: 1.55;}
.chat-container {display: flex;flex-direction: column;gap: 12px;width: 98%;margin: 0 auto;padding: 16px;background-color: #f2f2f2;border-radius: 12px;box-sizing: border-box;}
.message {display: flex;width: 100%;}
.bubble {max-width: 75%;padding: 10px 14px;font-family: sans-serif;font-size: 15px;line-height: 1.4;position: relative;box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);}
.bubble p {margin: 0;padding-bottom: 4px;}
.time {display: block;font-size: 11px;text-align: right;opacity: 0.6;}
.username {display: block;font-size: 11px;text-align: left;opacity: 0.6;}
.incoming {justify-content: flex-start;}
.incoming .bubble {background-color: #ffffff;color: #333333;border-radius: 0px 12px 12px 12px;}
.outgoing {justify-content: flex-end;}
.outgoing .bubble {background-color: #007aff;color: #ffffff;border-radius: 12px 12px 0px 12px;}
/* Input layout bar */
.chat-input-area {display: flex;padding: 12px;gap: 8px;}
.chat-input-area input {flex: 1;padding: 10px 16px;border: 1px solid #e0e0e0;border-radius: 20px;outline: none;font-size: 14px;height: 58px;}
.chat-input-area input:focus {border-color: #007aff;}
/* Send icon button */
.send-btn {background: #007aff;border: none;width: 38px;height: 38px;border-radius: 50%;display: flex;align-items: center;justify-content: center;cursor: pointer;transition: background 0.2s;margin-top: 10px;}
.send-btn:hover {background: #0063cc;}
.send-btn svg {width: 28px;height: 28px;fill: #ffffff;margin-left: 2px; /* Centers the paper airplane visual weight */}
h1{margin: 0;
      color: #153347;
      font-size: clamp(25px, 2.45vw, 34px);
      font-weight: 850;
      letter-spacing: -0.04em;
      line-height: 1.1;}
</style>
<div class='mainDataBox patch-1270'>
    <div class='text-right' style="position: absolute;top: 20px;right: 20px;">
        <a class="btn btn-logout btn-sm" href="" onClick='return closedatadiv();'>Close</a>
    </div>
    <div style="margin-left:30px;margin-top:20px;margin-bottom:20px;">
        <span class="title-kicker">Question ID : {{$QuestionID}}</span>
        <h1>View Question</h1>
        <p class="title-subtitle"><strong>Exam :</strong> {{$QuestionExam}}</p>
    </div>
    <div class="chat-container" style="margin-top:10px;margin-bottom:10px;">
        <strong>Question :</strong>
        {!! $QuestionsMCQ->mcq_question ?? 'No option available' !!}
    </div>
    @for($i=1;$i<=$QuestionsMCQ->mcq_op_count;$i++)
        <div class="chat-container" style="margin-top:10px;margin-bottom:10px;">
            <strong>Option {{$i}} :</strong>
            {!! $QuestionsMCQ->{'mcq_op_'.$i} ?? 'No option available' !!}
        </div>
    @endfor
    <div class="chat-container" style="margin-top:10px;margin-bottom:10px;">
        <strong>Description :</strong>
        {!! $QuestionsMCQ->mcq_d ?? 'No option available' !!}
    </div>
    
   
   
</div>
