<?php
namespace App\Filament\Resources\BlogCategoryResource\Pages;
use App\Filament\Resources\BlogCategoryResource;
use Filament\Actions\CreateAction;
class ManageRecords extends \Filament\Resources\Pages\ManageRecords {protected static string $resource=BlogCategoryResource::class;protected function getHeaderActions(): array {return [CreateAction::make()];}}
