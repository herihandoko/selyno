<?php
namespace App\Filament\Resources;
use App\Models\SeoRedirect;
use App\Filament\Resources\SeoRedirectResource\Pages;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Tables\Table;
use Filament\Forms\Components\{TextInput,Textarea,Toggle,Select,FileUpload};
use Filament\Tables\Columns\{TextColumn,IconColumn};
use Filament\Actions\{EditAction,DeleteAction};
class SeoRedirectResource extends Resource {
 protected static string | \UnitEnum | null $navigationGroup = "Settings";
 protected static ?string $model=SeoRedirect::class;
 public static function form(Schema $schema): Schema {return $schema->components([TextInput::make('source_path')->required()->maxLength(255)->unique(ignoreRecord:true)->regex('~^/(?!/)[A-Za-z0-9/_-]*$~'),TextInput::make('target_path')->required()->maxLength(255)->different('source_path')->regex('~^/(?!/)[A-Za-z0-9/_-]*$~'),Select::make('status_code')->options([301=>'301 Permanent',302=>'302 Temporary'])->default(301)->required(),Toggle::make('enabled')->default(true)]);}
 public static function table(Table $table): Table {return $table->columns([TextColumn::make('source_path')->searchable(),TextColumn::make('target_path'),TextColumn::make('status_code'),IconColumn::make('enabled')->boolean()])->recordActions([EditAction::make(),DeleteAction::make()]);}
 public static function getPages(): array {return ['index'=>Pages\ManageRecords::route('/')];}
}
