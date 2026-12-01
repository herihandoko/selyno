<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
class VerifyTurnstile {
 public function handle(Request $request, Closure $next, string $action) {
  if (!config('selyno.turnstile_enabled')) return $next($request);
  $token=$request->input('cf-turnstile-response');
  $secret=config('selyno.turnstile_secret');
  $host=config('selyno.turnstile_hostname');
  $valid=false;
  if (is_string($token) && strlen($token)>0 && strlen($token)<=2048 && $secret && $host) {
   try {
    $response=Http::asForm()->connectTimeout(3)->timeout(8)->post('https://challenges.cloudflare.com/turnstile/v0/siteverify',['secret'=>$secret,'response'=>$token]);
    $valid=$response->successful() && $response->json('success')===true && $response->json('action')===$action && $response->json('hostname')===$host;
   } catch (\Throwable $e) { Log::warning('Turnstile verification unavailable',['action'=>$action]); }
  }
  $request->request->remove('cf-turnstile-response');
  if (!$valid) { Log::notice('Turnstile rejected',['action'=>$action]); throw ValidationException::withMessages(['challenge'=> $request->route('locale')==='id'?'Verifikasi keamanan gagal. Silakan coba lagi.':'Security verification failed. Please try again.']); }
  return $next($request);
 }
}
