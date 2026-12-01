<?php
namespace App\Filament\Resources;
use App\Models\User;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
class UserResource extends Resource {
 protected static string | \UnitEnum | null $navigationGroup = "Administration";
 protected static ?string $model = User::class;
 public static function table(Table $table): Table { return $table->columns([TextColumn::make('name')->searchable(),TextColumn::make('email')->searchable(),TextColumn::make('roles.name')->badge(),TextColumn::make('created_at')->dateTime()->sortable()]); }
 public static function getPages(): array { return ['index'=>UserResource\Pages\ListUsers::route('/')]; }
}
