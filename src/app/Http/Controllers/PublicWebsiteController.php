<?php
namespace App\Http\Controllers;
use App\Services\PublicContent;
use Illuminate\Support\Facades\App;
class PublicWebsiteController extends Controller {
 public function __construct(private PublicContent $content) {}
 private function render(string $locale,string $view,array $data=[]){
  App::setLocale($locale);
  return view('site.'.$view,['t'=>fn($en,$id)=>$locale==='id'?$id:$en,'l'=>fn($record,$field)=>$this->content->localized($record,$field,$locale),'path'=>fn($path='')=>url('/'.$locale.$path),'locale'=>$locale,'content'=>$this->content,'config'=>$this->content->config(),'media'=>app(\App\Services\MediaUrl::class)]+$data);
 }
 public function home(string $locale){return $this->render($locale,'home',['featured'=>$this->content->featured()]);}
 public function catalog(string $locale){return $this->render($locale,'catalog');}
 public function product(string $locale,string $slug){return $this->render($locale,'product',['record'=>$this->content->product($slug)]);}
 public function blog(string $locale){return $this->render($locale,'blog',['articles'=>$this->content->articles()->paginate(9)]);}
 public function article(string $locale,string $slug){$record=$this->content->article($slug);return $this->render($locale,'article',['record'=>$record,'related'=>$record->relatedArticles()->get()]);}
 public function page(string $locale,string $slug){return $this->render($locale,'page',['record'=>$this->content->page($slug)]);}
 public function contact(string $locale){return $this->render($locale,'contact');}
 public function demo(string $locale,string $slug){$record=$this->content->product($slug);abort_unless($record->demo_enabled && filter_var($record->demo_url,FILTER_VALIDATE_URL) && in_array(parse_url($record->demo_url,PHP_URL_SCHEME),['https','http'],true),404);return $this->render($locale,'demo',['record'=>$record]);}
}
