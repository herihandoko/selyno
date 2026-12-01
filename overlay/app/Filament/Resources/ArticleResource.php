<?php
namespace App\Filament\Resources;
use App\Models\Article;
use App\Filament\Resources\ArticleResource\Pages;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Forms\Components\{TextInput, Textarea, Toggle, Select, FileUpload, DateTimePicker, RichEditor};
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\{EditAction, DeleteAction};
class ArticleResource extends Resource {
 protected static string | \UnitEnum | null $navigationGroup = "Content";
 protected static ?string $model = Article::class;
 public static function form(Schema $schema): Schema { return $schema->components([TextInput::make('slug')->maxLength(255)->required()->unique(ignoreRecord: true)->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/'),TextInput::make('title_en')->maxLength(255)->required(),TextInput::make('title_id')->maxLength(255)->required(),RichEditor::make('body_en'),RichEditor::make('body_id'),DateTimePicker::make('published_at')->helperText('Future date delays public visibility; empty means immediate.'),FileUpload::make('featured_image')->image()->acceptedFileTypes(['image/jpeg','image/png','image/webp'])->disk('public')->directory('content')->maxSize(2048),FileUpload::make('og_image')->image()->acceptedFileTypes(['image/jpeg','image/png','image/webp'])->disk('public')->directory('content')->maxSize(2048),Select::make('blog_category_id')->relationship('category','name_en')->searchable()->preload(),Select::make('author_id')->relationship('author','name',fn($q)=>$q->where('is_admin',true))->searchable(),Select::make('tags')->multiple()->relationship('tags','name_en')->searchable()->preload(),Textarea::make('excerpt_en'),Textarea::make('excerpt_id'),Select::make('status')->options(['draft'=>'Draft','published'=>'Published','archived'=>'Archived'])->default('draft')->required(),TextInput::make('seo_title_en')->maxLength(255),TextInput::make('seo_title_id')->maxLength(255),Textarea::make('seo_description_en'),Textarea::make('seo_description_id')]); }
 public static function table(Table $table): Table { return $table->columns([TextColumn::make('slug')->searchable()->sortable(),TextColumn::make('title_en')->searchable()->sortable(),TextColumn::make('status')->badge()->searchable()->sortable(),TextColumn::make('published_at')->dateTime()->sortable()])->filters([\Filament\Tables\Filters\SelectFilter::make('status')->options(['draft'=>'Draft','published'=>'Published','archived'=>'Archived'])])->recordActions([EditAction::make(), DeleteAction::make()]); }
 public static function getPages(): array { return ['index' => Pages\ManageArticles::route('/')]; }
 
}
