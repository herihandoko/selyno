<?php
namespace App\Filament\Resources\NavigationItemResource\Pages;
use App\Filament\Resources\NavigationItemResource;
use Filament\Actions\CreateAction;
class ManageRecords extends \Filament\Resources\Pages\ManageRecords {protected static string $resource=NavigationItemResource::class; protected function getHeaderActions(): array {return [CreateAction::make()];}}
