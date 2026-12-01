<?php
namespace App\Filament\Resources\ArticleResource\Pages;
use App\Filament\Resources\ArticleResource;
use Filament\Resources\Pages\ManageRecords;
use Filament\Actions\CreateAction;
class ManageArticles extends ManageRecords { protected static string $resource = ArticleResource::class; protected function getHeaderActions(): array { return [CreateAction::make()]; } }
