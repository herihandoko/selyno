<?php
namespace App\Filament\Resources;
use Spatie\Permission\Models\Permission;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
class PermissionResource extends Resource {
 protected static string | \UnitEnum | null $navigationGroup = "Administration";
 protected static ?string $model = Permission::class;
 public static function table(Table $table): Table { return $table->columns([TextColumn::make('name')->searchable(),TextColumn::make('guard_name')->searchable()]); }
 public static function getPages(): array { return ['index'=>PermissionResource\Pages\ListPermissions::route('/')]; }
}
