<?php

//use App\Http\Controllers\Api\V1\Dahboard\ClientsController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\FinancialReportController;
use App\Http\Controllers\Api\V1\Dashboard\SliderController;
use App\Http\Controllers\Api\V1\Dashboard\PackageController;
use App\Http\Controllers\Api\V1\Dashboard\SectionController;
use App\Http\Controllers\Api\V1\Dashboard\SubSectionController;
use App\Http\Controllers\Api\V1\Dashboard\AdminNotficationController;
use App\Http\Controllers\Api\V1\Dashboard\{AnnouncementController, UserSubscriptionController,  HomeController, PermissionController, ClientsController, RoleController, AuthController, CityController, ProviderController, ProviderRequestController, SettingController, UserController};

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

Route::prefix("auth")->group(function () {
    Route::middleware(["auth:api"])->group(function () {
        Route::post('resend-otp', [AuthController::class, 'resendOTP']);
        Route::post('verify-otp', [AuthController::class, 'verifyOTP']);
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('profile', [AuthController::class, 'profile']);

        Route::put('update-profile', [AuthController::class, 'updateProfile']);

        Route::post('changpassword', [AuthController::class, 'changePassword']);
        Route::post('reset-password', [AuthController::class, 'resetPassword']);
        Route::delete('delete-account', [AuthController::class, 'deleteAccount']);
    });
    Route::post('login', [AuthController::class, 'login']);
    Route::post('forget-password', [AuthController::class, 'forgetPassword']);
    Route::post('send-otp', [AuthController::class, 'sendOTP']);
});


Route::middleware(["auth:api"])->group(function () {
    # Roles
    Route::get('roles/toggle/{role}', [RoleController::class, "toggle"]);

    Route::apiResource('roles', RoleController::class);

    # Permission
    Route::get('permissions', PermissionController::class);

    # Permission
    Route::get('Home', [HomeController::class, "index"]);

    # cities
    Route::get('cities/toggle/{city}', [CityController::class, "toggleCityStatus"]);
    Route::apiResource('cities', CityController::class);

    # Setting
    Route::apiResource('settings', SettingController::class);

    #Subscriptions
    Route::get("subscriptions", [UserSubscriptionController::class, "get_data"]);
    Route::get("subscriptions-details/show/{subscription}", [UserSubscriptionController::class, "showSubscriptions"]);
    Route::get("subscriptions/show/{user_id}", [UserSubscriptionController::class, "show"]);
    Route::post("subscriptions/deactivate/{subscription}", [UserSubscriptionController::class, "deActivate"]);
    Route::post("subscriptions/extention/{subscription}", [UserSubscriptionController::class, "extends"]);

    #Announcement Store Payments
    Route::get("announcements/store-payments", [AnnouncementController::class, "getPayments"]);
    Route::get("announcements/show/store-payments/{id}", [AnnouncementController::class, "getPaymentsDetails"]);

    #Finacial Statisctics
    Route::get("financial_reports", [FinancialReportController::class, "index"]);
    Route::get("financial_reports/show/{id}", [FinancialReportController::class, "show"]);
    Route::get("financial_reports/summary", [FinancialReportController::class, "Summary"]);
    Route::get('financial-transactions/{reports_id}/invoice',[FinancialReportController::class, 'invoiceGenerate'])->name('financial.invoice.download');
    Route::get('financial-reports/export', [FinancialReportController::class, 'export']);

    # Users
    Route::post('admins/toggle/{admin}', [UserController::class, "toggleAdminStatus"]);
    Route::get('admins', [UserController::class, "get_index"]);
    Route::apiResource('admins', UserController::class)->except("index");

    # Clients
    Route::get('users/toggle/{user}', [ClientsController::class, "toggleUserStatus"]);
    Route::get('users', [ClientsController::class, "get_index"]);

    Route::apiResource('users', ClientsController::class)->except("index");

    Route::get('providers/toggle/{user}', [ProviderController::class, "toggleProviderStatus"]);
    Route::apiResource('providers', ProviderController::class);

    #Announcements
    Route::get('announcements/toggle/{announcement}', [AnnouncementController::class, "toggleAnnouncementStatus"]);
    Route::apiResource('announcements', AnnouncementController::class);
    Route::get("announcement-statics", [AnnouncementController::class, "additionalAnnouncements"]);
    #sliders
    Route::apiResource('sliders', SliderController::class);

    #Sections
    Route::apiResource('sections', SectionController::class);
    Route::apiResource('sub-sections', SubSectionController::class);

    #Packages
    Route::get('packages/toggle/{package}', [PackageController::class, 'togglePackageStatus']);
    Route::apiResource('packages', PackageController::class);

    # Provider Requests
    Route::get("provider-requests", [ProviderRequestController::class, "index"]);
    Route::get("show-provider-requests-data/{id}", [ProviderRequestController::class, "show"]);
    Route::post("provider-requests/update-status/{id}", [ProviderRequestController::class, "updateStatus"]);

    #Admin Notifications 
    Route::post("admin-notifications/get-users" ,[ AdminNotficationController::class , "getAllUsers"]);

    Route::apiResource("admin-notifications" , AdminNotficationController::class);
    # Chat
    include __DIR__ . '/chat.php';

    # Notification
    include __DIR__ . '/notification.php';
});
