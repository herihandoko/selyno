<?php
namespace App\Services;
use App\Models\{Product,Article,Page,NavigationItem,WebsiteConfig};
class PublicContent {
 public function config(): WebsiteConfig { return WebsiteConfig::findOrFail(1); }
 public function products() { return Product::published()->with('category')->orderBy('sort_order')->orderBy('id'); }
 public function featured() { return $this->products()->where('featured',true)->limit(3)->get(); }
 public function product(string $slug): Product { return $this->products()->with('screenshots.mediaAsset')->where('slug',$slug)->firstOrFail(); }
 public function articles() { return Article::published()->with(['category','tags'])->orderByDesc('published_at')->orderByDesc('id'); }
 public function article(string $slug): Article { return $this->articles()->where('slug',$slug)->firstOrFail(); }
 public function page(string $slug): Page { return Page::published()->where('slug',$slug)->firstOrFail(); }
 public function navigation(string $location) { return NavigationItem::where('location',$location)->where('enabled',true)->orderBy('sort_order')->orderBy('id')->get(); }
 public function localized($record,string $field,string $locale): string { abort_unless(in_array($locale,['en','id'],true),404); return (string) ($record->{$field.'_'.$locale} ?: $record->{$field.'_en'}); }
}
