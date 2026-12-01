<?php
namespace App\Filament\Pages;
use Filament\Pages\Page;
class SystemHealth extends Page {
 protected static string | \UnitEnum | null $navigationGroup='Administration';
 protected string $view='filament.pages.system-health';
 public static function canAccess(): bool { $user=auth()->user();return $user && $user->is_admin && $user->hasRole('super-admin'); }
 protected function getViewData(): array {abort_unless(static::canAccess(),403);return ['health'=>app(\App\Services\SystemHealth::class)->snapshot()];}
}
