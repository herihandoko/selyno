<?php
namespace App\Livewire;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Locked;
use App\Models\Category;
use App\Services\PublicContent;
class ProductCatalog extends Component {
 use WithPagination;
 #[Locked] public string $locale='en';
 public string $search='';
 public string $category='';
 public function updatedSearch(){ $this->resetPage(); }
 public function updatedCategory(){ $this->resetPage(); }
 public function render(){
  $content=app(PublicContent::class);$q=$content->products();
  if($this->category!=='')$q->whereHas('category',fn($c)=>$c->where('slug',$this->category));
  if(trim($this->search)!==''){$term='%'.mb_substr(trim($this->search),0,100).'%';$q->where(fn($x)=>$x->where('name','like',$term)->orWhere('title_en','like',$term)->orWhere('title_id','like',$term));}
  return view('site.catalog-list',['products'=>$q->paginate(12),'categories'=>Category::whereHas('products',fn($p)=>$p->published())->orderBy('name')->get(),'content'=>$content,'media'=>app(\App\Services\MediaUrl::class),'locale'=>$this->locale]);
 }
}
