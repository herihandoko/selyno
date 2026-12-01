<?php
namespace App\Filament\Resources\MediaAssetResource\Pages;
use App\Filament\Resources\MediaAssetResource;
use Filament\Resources\Pages\ManageRecords;
use Filament\Actions\CreateAction;
class ManageMediaAssets extends ManageRecords { protected static string $resource = MediaAssetResource::class; protected function getHeaderActions(): array { return [CreateAction::make()]; } }
