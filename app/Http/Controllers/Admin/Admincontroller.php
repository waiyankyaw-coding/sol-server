<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class Admincontroller extends Controller
{
    public function Home (){
        $userdata = User::get()->all();
        $totalDeposits = User::sum('balance');
        $profile = auth()->user();

         return response()->json([
            'message' => true,
            'data' => $userdata,
            'profile' =>$profile,
            'depositData' => $totalDeposits,
         ]);
    }
     public function Profile (Request $request){
                $request->validate([
                    'username' => 'required',
                    'email' => 'required|unique:users,email',
                    'phone'=>'required|max:15',
                    'location'  => 'required'
                ],[]);
                    User::where('id',auth()->user()->id)->update([
                        'name' => $request->username,
                        'email' => $request->email,
                        'phone' => $request->phone,
                        'location' => $request->location,
                    ]);
               return response()->json([
                'message' => true,
                'successfully' => 'successfully updated.'
               ]);
     }
     public function Agent (Request $request) {

         $request->validate([
             'agentname' => 'required',
             'email' => 'required|unique:users,email',
             'password' => 'required|min:6',
             'confirmpassword' => 'required|same:password',
         ],[
            'confirmpassword.same'=>'password does not  match '
         ]);
      User::create([
           'name' => $request->agentname,
           'email' => $request->email,
           'password' => Hash::make($request->confirmpassword),
           'role' => 'agent',
           'phone' => '000000000',
           'balance' => 0,
            'email_verified_at' => Carbon::now(),
            'account_id' => 'SOL-'.strtoupper(Str::random(10)),

      ]);
      return response()->json([
        'message' => true,
      ]);
     }
     public function ManagerChangepassword (Request $request) {
          $oldPassword = auth()->user()->password;
            $request->validate([
                  'currentpassword' => 'required',
                   'newpassword' => 'required',
                   'confirmpassword' => 'required|same:newpassword'
            ],[
             'currentpassword.required' => 'Please enter your current password.',
             'newpassword.required' => 'Please take a new password.',
             'newpassword.min' => 'New password must be at least 6 characters.',
             'newpassword.max' => 'New password cannot exceed 12 characters.',
             'confirmpassword.required' => 'Please confirm your new password.',
             'confirmpassword.same' => 'Your new password does not match.'

            ]);
            if(Hash::check($request->currentpassword,$oldPassword)){
                  User::where('id',auth()->user()->id)->update([
                     'password' => Hash::make($request->newpassword),
                  ]);
                         Auth::guard('web')->logout();
                         $request->session()->invalidate();
                         $request->session()->regenerateToken();
            } else{
                  throw ValidationException::withMessages([
                                     'currentpassword' => ['current password is incorrect.'],
                      ]);
            };
            return response()->json([
                'success' => true,
                'message' => 'success',
            ]);

     }
     public function MdepoInfo (Request $request) {
    $currentAccountId = auth()->user()->account_id;
                $request -> validate([
                    'account_id' => 'required|not_in:'.$currentAccountId,
                ],[
                    'account_id.required' => 'account id  need to provide to do action.',
                    'account_id.not_in' => 'receiver account id is match  with your id.',
                ]);
                         $data =User::where('account_id',$request->account_id)->get();

                         return response()->json([
                            'message'=> true,
                            'data' => $data
                         ]);
     }
       public function Minfo (Request $request) {
            $data = User::where('account_id',$request->account_id)->get();
            return response()->json([
                'message' => true,
                'data' => $data,
            ]);
       }
        public function Mtransfer (Request $request){
             $currentAccountId = auth()->user()->account_id;
                  $request->validate([
                      'amount' => 'required|numeric|min:1|max:1000000'
                  ]);
                  User::where('account_id',$request->account_id)->increment('balance', $request->amount);
                    User::where('account_id',$currentAccountId)->decrement('balance', $request->amount);
                    Transaction::create([
            'sender_name' => auth()->user()->name,
            'sender_id'=>auth()->user()->account_id,
            'note' =>  'in bank deposit',
            'amount' => $request->amount,
            'transaction_code' => Str::random(15),
            'receiver_id' => $request->account_id,
          ]);

                  return response()->json([
                    'message'=>true
                  ]);
        }
        public function Mwithdraw (Request $request){
          $currentAccountId = auth()->user()->account_id;
                $request -> validate([
                    'account_id' => 'required|not_in:'.$currentAccountId,
                ],[
                    'account_id.required' => 'account id  need to provide to do action.',
                    'account_id.not_in' => 'receiver account id is match  with your id.',
                ]);
                         $data =User::where('account_id',$request->account_id)->get();

                         return response()->json([
                            'message'=> true,
                            'data' => $data
                         ]);
        }
        public function Mwdraw (Request $request){
              $limit = User::select('balance')->where('account_id',$request->account_id)->first();

                 $request->validate([
                      'amount' => 'required|numeric|min:50|max:'.$limit->balance,
                  ]);

                  User::where('account_id',$request->account_id)->decrement('balance', $request->amount);
                           Transaction::create([
            'sender_name' => auth()->user()->name,
            'sender_id'=>auth()->user()->account_id,
            'note' =>  'in bank withdraw',
            'amount' => $request->amount,
            'transaction_code' => Str::random(15),
            'receiver_id' => $request->account_id,
          ]);
                  return response()->json([
                    'message'=>true
                  ]);
        }
        public function Users (){
         $data =User::get()->all();
        return response()->json([
            'message'=>true,
            'data' => $data,
        ]);
        }
        public function Udelete (Request $request) {
            User::where('account_id',$request->id)->delete();
            return response()->json([
                'message'=>true
            ]);
        }
}
