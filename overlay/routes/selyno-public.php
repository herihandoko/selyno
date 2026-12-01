<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicWebsiteController as Site;
Route::post('/marketing/attribution',[\App\Http\Controllers\AttributionController::class,'store'])->middleware('throttle:30,1')->name('site.attribution');
Route::get('/robots.txt',[\App\Http\Controllers\SeoController::class,'robots']);
Route::get('/sitemap.xml',[\App\Http\Controllers\SeoController::class,'sitemap']);
Route::get('/{key}.txt',function(string $key){$s=app(\App\Services\IndexNow::class);abort_unless($s->ready() && hash_equals($s->key(),$key),404);return response($key,200,['Content-Type'=>'text/plain']);})->where('key','[A-Za-z0-9-]{8,128}');
Route::get('/health/ready',function(){ $checks=app(\App\Services\SystemHealth::class)->readiness(); $ok=collect($checks)->every(fn($c)=>$c['ok']); return response()->json(['status'=>$ok?'ok':'unavailable'],$ok?200:503,['Cache-Control'=>'no-store']); })->middleware('throttle:30,1');
Route::redirect('/', '/en');
Route::prefix('{locale}')->where(['locale'=>'en|id'])->middleware(\App\Http\Middleware\SeoRedirectMiddleware::class)->group(function(){
 Route::get('/',[Site::class,'home'])->name('site.home');
 Route::get('/products',[Site::class,'catalog'])->name('site.catalog');
 Route::get('/products/{slug}',[Site::class,'product'])->name('site.product');
 Route::post('/products/{slug}/inquiry',[\App\Http\Controllers\LeadSubmissionController::class,'store'])->middleware(['throttle:5,1', \App\Http\Middleware\VerifyTurnstile::class.':inquiry'])->name('site.inquiry');
 Route::get('/demo/{slug}',[Site::class,'demo'])->name('site.demo');
 Route::get('/blog',[Site::class,'blog'])->name('site.blog');
 Route::get('/blog/{slug}',[Site::class,'article'])->name('site.article');
 Route::get('/contact',[Site::class,'contact'])->name('site.contact');
 Route::get('/{slug}',[Site::class,'page'])->where('slug','about|privacy-policy|terms')->name('site.page');
});

Route::fallback(fn()=>abort(404))->middleware(\App\Http\Middleware\SeoRedirectMiddleware::class);
