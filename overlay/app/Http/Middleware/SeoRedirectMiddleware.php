<?php
namespace App\Http\Middleware;
use App\Models\SeoRedirect;
use Closure;
use Illuminate\Http\Request;
class SeoRedirectMiddleware {
 public function handle(Request $request, Closure $next) {
  if (!$request->isMethod('GET') && !$request->isMethod('HEAD')) return $next($request);
  $source='/'.trim($request->path(),'/');
  $safe=fn($p)=>preg_match('~^/(?:en|id)(?:/(?:products(?:/[a-zA-Z0-9_-]+)?|blog(?:/[a-zA-Z0-9_-]+)?|about|contact|privacy-policy|terms))?$~D',$p);
  if (!preg_match('~^/(?:[a-zA-Z0-9_-]+/)*[a-zA-Z0-9_-]+$~D',$source) || preg_match('~^/(admin|login|logout|forgot-password|reset-password|livewire|storage|api|up)(/|$)~i',$source)) return $next($request);
  $rule=SeoRedirect::where('source_path',$source)->where('enabled',true)->first();
  if (!$rule || !$safe($rule->target_path) || !in_array($rule->status_code,[301,302],true) || $source===$rule->target_path) return $next($request);
  if (SeoRedirect::where('source_path',rtrim($rule->target_path,'/'))->where('enabled',true)->exists()) return $next($request);
  return redirect()->to($rule->target_path,$rule->status_code);
 }
}
