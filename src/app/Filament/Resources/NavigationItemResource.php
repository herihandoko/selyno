<?php
namespace App\Filament\Resources;
use App\Models\NavigationItem;
use App\Filament\Resources\NavigationItemResource\Pages;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Tables\Table;
use Filament\Forms\Components\{TextInput,Textarea,Toggle,Select,FileUpload};
use Filament\Tables\Columns\{TextColumn,IconColumn};
use Filament\Actions\{EditAction,DeleteAction};
class NavigationItemResource extends Resource {
 protected static string | \UnitEnum | null $navigationGroup = "Settings";
 protected static ?string $model=NavigationItem::class;
 public static function form(Schema $schema): Schema {return $schema->components([Select::make('location')->options(['header'=>'Header','footer_products'=>'Footer Products','footer_company'=>'Footer Company','footer_legal'=>'Footer Legal'])->required(),TextInput::make('label_en')->required()->maxLength(255),TextInput::make('label_id')->required()->maxLength(255),TextInput::make('url')->required()->maxLength(255)->regex('~^/(?!/)[A-Za-z0-9/_-]*$~'),TextInput::make('sort_order')->integer()->minValue(0)->default(0)->required(),Toggle::make('enabled')->default(true)]);}
 public static function table(Table $table): Table {return $table->columns([TextColumn::make('location')->sortable(),TextColumn::make('label_en')->searchable(),TextColumn::make('url'),TextColumn::make('sort_order')->sortable(),IconColumn::make('enabled')->boolean()])->recordActions([EditAction::make(),DeleteAction::make()]);}
 public static function getPages(): array {return ['index'=>Pages\ManageRecords::route('/')];}
}
