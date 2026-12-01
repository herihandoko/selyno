<?php
namespace App\Services;
use Illuminate\Support\Facades\Storage;
class MediaUrl {
 public function resolve(?string $path, string $fallback='images/social-cover.png'): string {
  if (!is_file(public_path($fallback))) $fallback='images/social-cover.png';
  if (!$path || !preg_match('~^[a-zA-Z0-9_./-]+$~D',$path) || str_contains($path,'..') || str_starts_with($path,'/')) return asset($fallback);
  if (str_starts_with($path,'images/') && is_file(public_path($path))) return asset($path);
  return Storage::disk('public')->exists($path) ? Storage::disk('public')->url($path) : asset($fallback);
 }
}
