<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LobbyController;
use App\Http\Controllers\Admin\Admincontroller;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\User\Registeruserdata;
use App\Http\Controllers\User\AccountController;
use App\Http\Controllers\User\TransferController;


Route::get('/', function () {
    return ['Laravel' => app()->version()];
});
Route::get('/userdata',[Registeruserdata::class,'userdata'])->middleware('auth:sanctum');

Route::prefix('/transfer')->middleware('auth:sanctum')->group(function(){
   Route::post('/getreceiverid',[TransferController::class,'getaccountid']);
   Route::get('/getinfo',[TransferController::class,'getinfo']);
   Route::post('/toother',[TransferController::class,'transfer']);
   Route::get('/transcation',[TransactionController::class,'getTransferDetails']);
   Route::post('/receipt',[TransactionController::class,'Receiptcreator']);
});
Route::prefix('account')->middleware('auth:sanctum')->group(function (){
    Route::get('/info',[AccountController::class,'Info']);
    Route::post('/edit',[AccountController::class,'Edit']);
    Route::post('/changepassword',[AccountController::class,'changePassword']);
    Route::post('/customerservice',[AccountController::class,'Customerservice']);
    Route::get('/admin',[Admincontroller::class,'Home']);
    Route::post('/profile',[Admincontroller::class,'Profile']);
    Route::post('/agent',[Admincontroller::class,'Agent']);
    Route::post('/managerchangepassword',[Admincontroller::class,'ManagerChangepassword']);
    Route::post('/mdeposit',[Admincontroller::class,'MdepoInfo']);
    Route::post('/minfo',[Admincontroller::class,'Minfo']);
    Route::post('/mtransfer',[Admincontroller::class,'Mtransfer']);
    Route::post('/mwithdraw',[Admincontroller::class,'Mwithdraw']);
    Route::post('/mwdraw',[Admincontroller::class,'Mwdraw']);
    Route::get('/users',[Admincontroller::class,'Users']);
    Route::post('/userdelete',[Admincontroller::class,'Udelete']);
});


require __DIR__.'/auth.php';
