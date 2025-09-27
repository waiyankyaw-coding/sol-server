<?php

namespace App\Http\Controllers\User;

use session;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TransferController extends Controller
{
  public function getaccountid (Request $request){

         $request->validate([
                'account_id' => 'required|different:sender_id'
         ],[
                'account_id' => 'receiver account id is need to provide.',
                'account_id.different' => 'receiver account id is match  with your id.',
         ]);

        return  response()->json([
            'success' => true,
            'message' => 'account_id received',
        ]);

  }
  public function getinfo ( Request $request){


            $info = User::where('account_id',$request->account_id)->get();
           return response()->json([
            'success' => true,
            'info' =>  $info
           ]);
  }
  public function transfer (Request $request) {
         $currentAmmount = auth()->user()->balance;
         $currentAccountId = auth()->user()->account_id;
           $request->validate([
            'amount' => 'required|min:1|numeric|max:'.$currentAmmount
           ],[
            'amount.max' => 'insufficient balance! your balance  is  ' .' ' .   $currentAmmount . ' '. '$',
            'amount.min' => '1$ is a mininum require to do an action',
            'amount.required' => 'the amount is need to provide to do an action.',
            'amount.numeric' => 'ammount must be a valid number.'
           ]);

           //this is adding transfer amount to the account.
           User::where('account_id',$request->account_id)->increment('balance', $request->amount);
           //this is subtracting from sender account.
          User::where('account_id',$currentAccountId)->decrement('balance', $request->amount);

          Transaction::create([
            'sender_name' => auth()->user()->name,
            'sender_id'=>$currentAccountId,
            'note' =>  $request->note,
            'amount' => $request->amount,
            'transaction_code' => Str::random(15),
            'receiver_id' => $request->account_id,
          ]);

          return response()->json([
            'success' =>true,
            'message' =>'successfully transfer'
          ]);
  }

}

