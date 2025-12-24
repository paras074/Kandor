<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;

use App\Http\Controllers\Auth\ConfirmablePasswordController;

use App\Http\Controllers\Auth\EmailVerificationNotificationController;

use App\Http\Controllers\Auth\EmailVerificationPromptController;

use App\Http\Controllers\Auth\NewPasswordController;

use App\Http\Controllers\Auth\PasswordResetLinkController;

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\RegisterationUserController;

use App\Http\Controllers\Auth\VerifyEmailController;

use App\Http\Controllers\Auth\UserProfileRegular;

use App\Http\Controllers\FrontController;


use App\Http\Controllers\Auth\PartnerRegisterOrEditController;

use Illuminate\Support\Facades\Route;



Route::get('/register__old', [RegisteredUserController::class, 'create'])->middleware('guest')->name('register');
				
Route::post('/register__old', [RegisteredUserController::class, 'store'])->middleware('guest');

Route::get('/user_register', [RegisterationUserController::class, 'create'])->middleware('guest')->name('user_register');

Route::post('/user_register', [RegisterationUserController::class, 'store'])->middleware('guest');

//Route::get('/', [FrontController::class, 'home__page'])->name('home__page');
Route::get('/', [FrontController::class, 'landing_page_new'])->name('landing_page_new');

Route::get('/home-kandor', [FrontController::class, 'home_kandor'])->name('home-kandor');

Route::get('/login', [AuthenticatedSessionController::class, 'create'])->middleware('guest')->name('login');

Route::get('/sp_login', [AuthenticatedSessionController::class, 'create_sp'])->middleware('guest')->name('sp_login');

Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('guest');

Route::post('/sp_login', [AuthenticatedSessionController::class, 'store_sp'])->middleware('guest');

Route::get('/advocate-login', [AuthenticatedSessionController::class, 'create_advocate'])->middleware('guest')->name('advocate-login');

Route::post('/advocate-login', [AuthenticatedSessionController::class, 'store_advocate'])->middleware('guest');

Route::post('/login-customer', [AuthenticatedSessionController::class, 'customerstore'])->middleware('guest');

Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->middleware('guest')->name('password.request');

Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->middleware('guest')->name('password.email');

Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->middleware('guest')->name('password.reset');

Route::post('/reset-password', [NewPasswordController::class, 'store'])->middleware('guest')->name('password.update');

Route::get('/verify-email', [EmailVerificationPromptController::class, '__invoke'])->middleware('auth')->name('verification.notice');

Route::get('/verify-email/{id}/{hash}', [VerifyEmailController::class, '__invoke'])->middleware(['auth', 'signed', 'throttle:6,1'])->name('verification.verify');

Route::post('/email/verification-notification', [EmailVerificationNotificationController::class, 'store'])->middleware(['auth', 'throttle:6,1'])->name('verification.send');

Route::get('/confirm-password', [ConfirmablePasswordController::class, 'show'])->middleware('auth') ->name('password.confirm');

Route::post('/confirm-password', [ConfirmablePasswordController::class, 'store'])->middleware('auth');

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth') ->name('logout');
          
Route::get('/register', [PartnerRegisterOrEditController::class, 'partner_register_or_edit'])->middleware('guest')->name('partner.register.partner_register_or_edit');

Route::post('/register', [PartnerRegisterOrEditController::class, 'submit_partner_register_or_edit'])->middleware('guest')->name('partner.register.submit_partner_register_or_edit');