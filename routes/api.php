<?php

use App\Http\Controllers\Api\SacramentApiController;
use App\Http\Controllers\RecordController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\AppointmentAvailabilityController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\IdVerificationController;
use App\Http\Controllers\FaceRecognitionController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PayMongoController;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\RequirementController;
use App\Http\Controllers\SupportApiController;
use App\Http\Controllers\MarriageBannController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\Api\BibleVerseApiController;
use App\Http\Controllers\Api\NotificationApiController; // 👈 IDINAGDAG
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/test', function () {
    return response()->json([
        'status' => 'Server is reachable',
        'timestamp' => now()->toIso8601String(),
    ]);
});

Route::prefix('v1')->group(function () {

    // ==================== PUBLIC ENDPOINTS ====================

    Route::post('/register', [SacramentApiController::class, 'registerMobileUser']);
    Route::post('/login', [SacramentApiController::class, 'loginMobileUser']);

    Route::post('/otp/login/send', [OtpController::class, 'sendLoginOtp']);
    Route::post('/otp/login/verify', [OtpController::class, 'verifyLoginOtp']);
    Route::post('/otp/register/send', [OtpController::class, 'sendRegisterOtp']);
    Route::post('/otp/register/verify', [OtpController::class, 'verifyRegisterOtp']);
    Route::post('/otp/password/send', [OtpController::class, 'sendPasswordResetOtp']);
    Route::post('/otp/password/verify', [OtpController::class, 'verifyPasswordResetOtp']);

    Route::get('/schedules', [ScheduleController::class, 'indexApi']);
    Route::get('/events', [ScheduleController::class, 'eventsApi']);

    Route::get('/availability/month', [AppointmentAvailabilityController::class, 'apiGetMonthAvailability']);
    Route::get('/availability/{sacrament}', [AppointmentAvailabilityController::class, 'apiGetSlots']);

    Route::get('/requirements/{sacrament}', [RequirementController::class, 'apiGetRequirements']);
    Route::get('/banns', [MarriageBannController::class, 'apiIndex']);
    Route::get('/calendar/events', [CalendarController::class, 'events']);

    Route::post('/paymongo/webhook', [PayMongoController::class, 'webhook']);

    Route::get('/bible-verse/today', [BibleVerseApiController::class, 'getTodayVerse']);

    // ==================== PROTECTED ENDPOINTS ====================

    Route::middleware('auth:sanctum')->group(function () {

        Route::post('/logout', [SacramentApiController::class, 'logoutMobileUser']);
        Route::get('/profile', [SacramentApiController::class, 'getUserProfile']);

        Route::get('/my-appointments', [AppointmentController::class, 'myAppointments']);
        Route::get('/appointments', [AppointmentController::class, 'index']);
        Route::get('/booked-slots', [AppointmentAvailabilityController::class, 'bookedSlots']);
        Route::get('/my-confirmed-appointments', [AppointmentController::class, 'getConfirmedAppointments']);

        Route::post('/book-baptism', [BookingController::class, 'storeBaptism']);
        Route::post('/book-communion', [BookingController::class, 'storeCommunion']);
        Route::post('/book-confirmation', [BookingController::class, 'storeConfirmation']);
        Route::post('/book-wedding', [BookingController::class, 'storeWedding']);
        Route::post('/book-funeral', [BookingController::class, 'storeFuneral']);

        Route::post('/booking/baptism', [BookingController::class, 'storeBaptism']);
        Route::post('/booking/communion', [BookingController::class, 'storeCommunion']);
        Route::post('/booking/confirmation', [BookingController::class, 'storeConfirmation']);
        Route::post('/booking/wedding', [BookingController::class, 'storeWedding']);
        Route::post('/booking/funeral', [BookingController::class, 'storeFuneral']);

        Route::post('/appointment', [AppointmentController::class, 'store']);
        Route::post('/certificates', [CertificateController::class, 'apiStore']);

        Route::post('/id-verifications', [IdVerificationController::class, 'apiStore']);
        Route::post('/face-recognitions', [FaceRecognitionController::class, 'apiStore']);

        Route::post('/payments', [PaymentController::class, 'apiStore']);
        Route::post('/paymongo/qrph', [PayMongoController::class, 'createQrPhPayment']);
        Route::get('/paymongo/status/{reference}', [PayMongoController::class, 'getStatus']);

        Route::get('/support/conversation', [SupportApiController::class, 'getOrCreateConversation']);
        Route::get('/support/messages', [SupportApiController::class, 'getMessages']);
        Route::post('/support/messages', [SupportApiController::class, 'sendMessage']);
        Route::get('/support/info', [SupportApiController::class, 'getSupportInfo']);

        Route::get('/availability', [AppointmentAvailabilityController::class, 'index']);
        Route::post('/availability', [AppointmentAvailabilityController::class, 'store']);
        Route::put('/availability/{id}', [AppointmentAvailabilityController::class, 'update']);
        Route::delete('/availability/{id}', [AppointmentAvailabilityController::class, 'destroy']);
        Route::patch('/availability/{id}/toggle', [AppointmentAvailabilityController::class, 'toggleActive']);

        // 👇 SAVE FCM TOKEN 👇
        Route::post('/save-fcm-token', function (Request $request) {
            $request->validate(['token' => 'required|string']);
            $request->user()->update(['fcm_token' => $request->token]);
            return response()->json(['success' => true]);
        });

        // 👇 BAGONG DAGDAG: NOTIFICATIONS API 👇
        Route::get('/notifications', [NotificationApiController::class, 'index']);
        Route::post('/notifications/{id}/read', [NotificationApiController::class, 'markAsRead']);
        // 👆 HANGGANG DITO 👆
    });

    if (app()->environment('local')) {
        Route::get('/routes', function () {
            $routes = collect(Route::getRoutes())->filter(function ($route) {
                return str_starts_with($route->uri(), 'api/v1');
            })->map(function ($route) {
                return [
                    'method' => implode('|', $route->methods()),
                    'uri'    => $route->uri(),
                    'name'   => $route->getName(),
                ];
            });
            return response()->json($routes);
        });
    }
});