<?php

namespace App\Http\Controllers\User;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Helpandsupport;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AccountController extends Controller
{
    public function Info (){
         return response()->json([
            "message"=>'success',
            "data" => auth()->user(),
         ]);
    }
    public function Edit (Request $request){
        $request->validate([
           'info.name' => "required",
           'info.email' => 'required',
           'info.phone' => 'required',
           'info.location' => 'required',
           'image' => 'required|file|image', // 10 MB max
        ],[

        ]);
        if($request->hasFile('image')){
               $file =  $request->file('image');
               $imgName = uniqid().'_'.$file->getClientOriginalName();
               $file->move(public_path('userprofiles/'),$imgName);
               if(auth()->user()->image && file_exists(public_path('userprofiles/'.auth()->user()->image))){
                   unlink(public_path('userprofiles/'.auth()->user()->image));
               };
               //update in db
         User::where('account_id',auth()->user()->account_id)->update([
        'name' =>  $request->info['name'],
        'email' => $request->info['email'],
        'phone'=>$request->info['phone'],
        'location' => $request->info['location'],
        'image' => $imgName,
     ]);
        };
    }
    // change password
    public function changePassword(Request $request){
        $oldPassword = auth()->user()->password;

            $request->validate([
                   'currentPassword' => 'required',
                   'newPassword' => 'required',
                   'confirmNewPassword' => 'required|same:newPassword'
            ],[
            'currentPassword.required' => 'Please enter your current password.',
             'newPassword.required' => 'Please take a new password.',
             'newPassword.min' => 'New password must be at least 6 characters.',
             'newPassword.max' => 'New password cannot exceed 12 characters.',
             'confirmNewPassword.required' => 'Please confirm your new password.',
             'confirmNewPassword.same' => 'Your new password does not match.'

            ]);

            if(Hash::check($request->currentPassword,$oldPassword)){
                  User::where('id',auth()->user()->id)->update([
                     'password' => Hash::make($request->newPassword),
                  ]);
                         Auth::guard('web')->logout();
                         $request->session()->invalidate();
                         $request->session()->regenerateToken();
            } else{
                  throw ValidationException::withMessages([
                                     'currentPassword' => ['current password is incorrect.'],
                      ]);
            };
            return response()->json([
                'success' => true,
                'message' => 'success',
            ]);
    }
    public function Customerservice (Request $request){
        $request -> validate([
               'phone' => 'required|numeric|min:20',
               'message' => 'required|max:150'
        ],[]);
          Helpandsupport::create([
             'phone' => $request->phone,
             'message' => $request->message,
             'account_id' => auth()->user()->account_id,
          ]);
          return response()->json([
            'success' => true,
            'message' => 'succeffuly'
          ]);
    }
}
