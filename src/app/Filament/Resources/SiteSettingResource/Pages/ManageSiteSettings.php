<?php
namespace App\Filament\Resources\SiteSettingResource\Pages;
use App\Filament\Resources\SiteSettingResource;
use Filament\Resources\Pages\ManageRecords;
use Filament\Actions\CreateAction;
class ManageSiteSettings extends ManageRecords { protected static string $resource = SiteSettingResource::class; protected function getHeaderActions(): array { return [CreateAction::make()]; } }
