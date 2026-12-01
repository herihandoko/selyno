<?php
namespace App\Filament\Resources;
use App\Models\SiteSetting;
use App\Filament\Resources\SiteSettingResource\Pages;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Forms\Components\{TextInput, Textarea, Toggle, Select, FileUpload, DateTimePicker};
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\{EditAction, DeleteAction};
class SiteSettingResource extends Resource {
 protected static string | \UnitEnum | null $navigationGroup = "Settings";
 protected static ?string $model = SiteSetting::class;
 public static function form(Schema $schema): Schema { return $schema->components([TextInput::make('key')->maxLength(255)->required()->unique(ignoreRecord: true),Textarea::make('value')]); }
 public static function table(Table $table): Table { return $table->columns([TextColumn::make('key')->searchable()->sortable()])->recordActions([EditAction::make(), DeleteAction::make()]); }
 public static function getPages(): array { return ['index' => Pages\ManageSiteSettings::route('/')]; }
 
}
