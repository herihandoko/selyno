<?php
namespace App\Http\Controllers;
use App\Services\PublicContent;
class SeoController extends Controller {
 public function robots() {
  if (!config('selyno.indexable')) return response("User-agent: *\nDisallow: /\n",200,['Content-Type'=>'text/plain']);
  $c=\App\Models\WebsiteConfig::findOrFail(1);
  $rules="Disallow: /admin\nDisallow: /login\nDisallow: /forgot-password\nDisallow: /reset-password\nDisallow: /en/demo/\nDisallow: /id/demo/\n";
  $text="User-agent: *\n".$rules;
  foreach(['OAI-SearchBot','PerplexityBot'] as $bot) $text.="\nUser-agent: $bot\n".($c->allow_ai_search?$rules:"Disallow: /\n");
  foreach(['GPTBot','Google-Extended','ClaudeBot'] as $bot) $text.="\nUser-agent: $bot\n".($c->allow_ai_training?$rules:"Disallow: /\n");
  return response($text."\nSitemap: ".rtrim(config('app.url'),'/')."/sitemap.xml\n",200,['Content-Type'=>'text/plain']);
 }
 public function sitemap(PublicContent $content) {
  abort_unless(config('selyno.indexable'),404);
  $paths=['','/products','/blog','/contact'];
  foreach($content->products()->pluck('slug') as $slug) $paths[]='/products/'.$slug;
  foreach($content->articles()->pluck('slug') as $slug) $paths[]='/blog/'.$slug;
  foreach(\App\Models\Page::published()->whereIn('slug',['about','privacy-policy','terms'])->pluck('slug') as $slug) $paths[]='/'.$slug;
  $xml=new \XMLWriter(); $xml->openMemory(); $xml->startDocument('1.0','UTF-8'); $xml->startElement('urlset'); $xml->writeAttribute('xmlns','http://www.sitemaps.org/schemas/sitemap/0.9');
  foreach($paths as $path) foreach(['en','id'] as $locale) { $xml->startElement('url'); $xml->writeElement('loc',rtrim(config('app.url'),'/').'/'.$locale.$path); $xml->endElement(); }
  $xml->endElement(); $xml->endDocument(); return response($xml->outputMemory(),200,['Content-Type'=>'application/xml']);
 }
}
