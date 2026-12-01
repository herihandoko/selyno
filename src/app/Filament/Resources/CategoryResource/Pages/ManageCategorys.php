<?php
namespace App\Filament\Resources\CategoryResource\Pages;
use App\Filament\Resources\CategoryResource;
use Filament\Resources\Pages\ManageRecords;
use Filament\Actions\CreateAction;
class ManageCategorys extends ManageRecords { protected static string $resource = CategoryResource::class; protected function getHeaderActions(): array { return [CreateAction::make()]; } }
