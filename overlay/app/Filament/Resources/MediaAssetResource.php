<?php
namespace App\Filament\Resources;
use App\Models\MediaAsset;
use App\Filament\Resources\MediaAssetResource\Pages;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Forms\Components\{TextInput,FileUpload};
use Filament\Tables\Columns\{TextColumn,ImageColumn};
use Filament\Actions\{EditAction,DeleteAction};
class MediaAssetResource extends Resource {
 protected static string | \UnitEnum | null $navigationGroup = "Catalog";
 protected static ?string $model=MediaAsset::class;
 public static function form(Schema $schema): Schema { return $schema->components([
  TextInput::make('name')->required()->maxLength(255),
  FileUpload::make('path')->image()->acceptedFileTypes(['image/jpeg','image/png','image/webp'])->disk('public')->directory('media-library')->maxSize(2048)->required()->disabled(fn(string $operation)=>$operation==='edit'),
  TextInput::make('alt_en')->maxLength(255),TextInput::make('alt_id')->maxLength(255),
 ]); }
 public static function table(Table $table): Table { return $table->columns([ImageColumn::make('path')->disk('public'),TextColumn::make('name')->searchable()->sortable(),TextColumn::make('screenshots_count')->counts('screenshots'),TextColumn::make('updated_at')->dateTime()->sortable()])->recordActions([EditAction::make(),DeleteAction::make()->visible(fn(MediaAsset $record)=>!$record->screenshots()->exists())]); }
 public static function getPages(): array { return ['index'=>Pages\ManageMediaAssets::route('/')]; }
}
