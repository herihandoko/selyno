<?php
namespace App\Filament\Resources;
use App\Models\ActivityLog;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
class ActivityLogResource extends Resource {
 protected static string | \UnitEnum | null $navigationGroup = "Administration";
 protected static ?string $model=ActivityLog::class;
 public static function table(Table $table): Table {return $table->columns([TextColumn::make('created_at')->dateTime()->sortable(),TextColumn::make('user.name')->placeholder('System'),TextColumn::make('subject_type')->searchable(),TextColumn::make('subject_id'),TextColumn::make('event')->badge(),TextColumn::make('changed_fields')->listWithLineBreaks()])->defaultSort('id','desc');}
 public static function getPages(): array {return ['index'=>ActivityLogResource\Pages\ListActivityLogs::route('/')];}
}
