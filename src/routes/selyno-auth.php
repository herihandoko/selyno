<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController as A;
Route::middleware('guest')->group(function(){
 Route::get('/login',[A::class,'show'])->name('login');
 Route::post('/login',[A::class,'login'])->middleware(['throttle:5,1', \App\Http\Middleware\VerifyTurnstile::class.':login'])->name('selyno.login.submit');
 Route::get('/forgot-password',[A::class,'forgot'])->name('password.request');
 Route::post('/forgot-password',[A::class,'send'])->middleware(['throttle:3,1', \App\Http\Middleware\VerifyTurnstile::class.':forgot'])->name('password.email');
 Route::get('/reset-password/{token}',[A::class,'reset'])->name('password.reset');
 Route::post('/reset-password',[A::class,'update'])->middleware('throttle:5,1')->name('password.update');
});
Route::post('/logout',[A::class,'logout'])->middleware('auth')->name('selyno.logout');
