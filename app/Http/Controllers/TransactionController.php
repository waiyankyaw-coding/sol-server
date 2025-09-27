<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function getTransferDetails () {
         $data = Transaction::where('sender_id',auth()->user()->account_id)->orderBy('updated_at','desc')->paginate(10);
         $receiverdetails = Transaction::where('receiver_id',auth()->user()->account_id)->orderBy('updated_at','desc')->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'isTransferDetails',
            'senderDetails' => $data,
            'receiverDetails' => $receiverdetails,
        ]);
    }
    public function Receiptcreator (Request $request){
        $data = Transaction::where('transaction_code',$request->code)->get();

        return response()->json([
            'success' => true,
            'message' => 'receipt is ready',
            'receipt' => $data
        ]);
    }
}
