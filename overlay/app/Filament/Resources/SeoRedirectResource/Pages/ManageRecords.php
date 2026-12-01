<?php
namespace App\Filament\Resources\SeoRedirectResource\Pages;
use App\Filament\Resources\SeoRedirectResource;
use Filament\Actions\CreateAction;
class ManageRecords extends \Filament\Resources\Pages\ManageRecords {protected static string $resource=SeoRedirectResource::class; protected function getHeaderActions(): array {return [CreateAction::make()];}}
