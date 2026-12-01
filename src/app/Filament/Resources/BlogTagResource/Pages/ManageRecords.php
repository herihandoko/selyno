<?php
namespace App\Filament\Resources\BlogTagResource\Pages;
use App\Filament\Resources\BlogTagResource;
use Filament\Actions\CreateAction;
class ManageRecords extends \Filament\Resources\Pages\ManageRecords {protected static string $resource=BlogTagResource::class;protected function getHeaderActions(): array {return [CreateAction::make()];}}
