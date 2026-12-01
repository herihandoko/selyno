<?php
namespace App\Filament\Resources;
use App\Models\BlogCategory;
use App\Filament\Resources\BlogCategoryResource\Pages;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\{EditAction,DeleteAction};
class BlogCategoryResource extends Resource {
 protected static string | \UnitEnum | null $navigationGroup = "Content";
 protected static ?string $model=BlogCategory::class;
 public static function form(Schema $schema): Schema {return $schema->components([TextInput::make('name_en')->required()->maxLength(255),TextInput::make('name_id')->required()->maxLength(255),TextInput::make('slug')->required()->maxLength(255)->unique(ignoreRecord:true)->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')]);}
 public static function table(Table $table): Table {return $table->columns([TextColumn::make('name_en')->searchable()->sortable(),TextColumn::make('name_id')->searchable(),TextColumn::make('slug')->searchable()])->recordActions([EditAction::make(),DeleteAction::make()]);}
 public static function getPages(): array {return ['index'=>Pages\ManageRecords::route('/')];}
}
