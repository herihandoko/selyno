<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Validation\Rules\Password as PasswordRule;
class AdminAuthController extends Controller {
 public function show(Request $r) { return view('auth.admin', ['mode'=>'login']); }
 public function login(Request $r) {
  $data=$r->validate(['email'=>'required|email|max:255','password'=>'required|string|max:1024']);
  if (!Auth::attempt($data+['is_admin'=>true],$r->boolean('remember'))) return back()->withErrors(['email'=>__('auth.failed')])->onlyInput('email');
  if (!Auth::user()->hasAnyRole(['super-admin','editor','sales'])) { Auth::logout(); $r->session()->invalidate(); $r->session()->regenerateToken(); return back()->withErrors(['email'=>__('auth.failed')])->onlyInput('email'); }
  $r->session()->regenerate(); return redirect('/admin');
 }
 public function forgot() { return view('auth.admin',['mode'=>'forgot']); }
 public function send(Request $r) {
  $r->validate(['email'=>'required|email|max:255']);
  Password::sendResetLink(['email'=>$r->email,'is_admin'=>true]);
  return back()->with('status',__('If an administrator account exists, a reset link will be sent.'));
 }
 public function reset(Request $r,string $token) { return view('auth.admin',['mode'=>'reset','token'=>$token]); }
 public function update(Request $r) {
  $data=$r->validate(['token'=>'required','email'=>'required|email|max:255','password'=>['required','confirmed',PasswordRule::min(12)]]);
  $status=Password::reset($data+['is_admin'=>true],function($user,$password){$user->forceFill(['password'=>Hash::make($password),'remember_token'=>Str::random(60)])->save(); event(new PasswordReset($user));});
  return $status===Password::PASSWORD_RESET ? redirect()->route('login')->with('status',__($status)) : back()->withErrors(['email'=>__($status)]);
 }
 public function logout(Request $r) { Auth::logout(); $r->session()->invalidate(); $r->session()->regenerateToken(); return redirect()->route('login'); }
}
