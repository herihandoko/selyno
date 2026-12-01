<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
class UseSelynoLogin {
 public function handle(Request $request, Closure $next) {
  if ($request->isMethod('GET') && $request->routeIs('filament.admin.auth.login')) return redirect()->route('login');
  return $next($request);
 }
}
