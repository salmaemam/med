<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\V1\GeneralController;
use App\Http\Controllers\Api\V1\Client\AuthController;
use App\Http\Controllers\Api\V1\Dashboard\SectionController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/
Route::controller(GeneralController::class)->group(function(){
    Route::get("cities/all","citiesIndex");

//Route::get('terms-and-conditions', 'getTermsAndConditions');

    #Static pages 
    Route::prefix("static-pages")->group(function(){
            Route::get('terms-and-conditions', 'getTermsAndConditions');
            Route::get('about-app', 'getAboutApp');
            Route::get('privacy-policy', 'getPrivacyPolicy');
    });

     Route::get('contact-us', 'getContactUs');
    Route::post('contact-us', 'contactUsSubmit');
});


Route::prefix("auth")->group(function () {
    Route::middleware(["auth:api"])->group(function () {
        Route::post('resend-otp', [AuthController::class, 'resendOTP']); #
        Route::post('verify-otp', [AuthController::class, 'verifyOTP']); #
        Route::post('logout', [AuthController::class, 'logout']); #
        Route::post('change-mobile', [AuthController::class, 'changeMobile']); #
        Route::post('mobile-verify-otp', [AuthController::class, 'mobileVerifyOTP']); #

        Route::post('chang-password', [AuthController::class, 'changePassword']); #
        Route::post('reset-password', [AuthController::class, 'resetPassword']);
        Route::delete('delete-account', [AuthController::class, 'deleteAccount']);

        Route::get("update-locale/{locale}", [AuthController::class, 'UpdateLocale']);
        Route::get("get-qr" , [AuthController::class , "getUserQr"]);
        Route::get('individual/profile', [AuthController::class, 'profileIndividual']); #
        Route::get('store/profile', [AuthController::class, 'profileStore']); #

        Route::post('complete-data', [AuthController::class, 'completeData']); #


    });
    Route::post('forget-password', [AuthController::class, 'forgetPassword']);
    Route::post('send-otp', [AuthController::class, 'sendOTP']);

  
    Route::post('register', [AuthController::class, 'Register']); #
    Route::post('login', [AuthController::class, 'Login']); #
//login-mobile
    Route::post('login-mobile', [AuthController::class, 'LoginBYMobile']); #

   
    
});


Route::get("sections" , [SectionController::class , "getSections"]);
Route::get("sub-sections/{section}" , [SectionController::class , "getSubSections"]);

Route::get("get-invitation-link" , [GeneralController::class , "inviteLink"]);
