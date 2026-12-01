<?php
namespace App\Filament\Resources;
use App\Models\Category;
use App\Filament\Resources\CategoryResource\Pages;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Forms\Components\{TextInput, Textarea, Toggle, Select, FileUpload, DateTimePicker};
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\{EditAction, DeleteAction};
class CategoryResource extends Resource {
 protected static string | \UnitEnum | null $navigationGroup = "Catalog";
 protected static ?string $model = Category::class;
 public static function form(Schema $schema): Schema { return $schema->components([TextInput::make('name')->maxLength(255)->required(),TextInput::make('slug')->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')->maxLength(255)->required()->unique(ignoreRecord: true),TextInput::make('name_id')->maxLength(255)->required()]); }
 public static function table(Table $table): Table { return $table->columns([TextColumn::make('name')->searchable()->sortable(),TextColumn::make('slug')->searchable()->sortable(),TextColumn::make('name_id')->searchable(),TextColumn::make('products_count')->counts('products')->sortable()])->recordActions([EditAction::make(), DeleteAction::make()->visible(fn (Category $record) => !$record->products()->exists())]); }
 public static function getPages(): array { return ['index' => Pages\ManageCategorys::route('/')]; }
 
}
