<?php
namespace App\Filament\Resources;
use App\Models\Product;
use App\Filament\Resources\ProductResource\Pages;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Forms\Components\{TextInput, Textarea, Toggle, Select, FileUpload, DateTimePicker, Repeater};
use Filament\Tables\Columns\{TextColumn, IconColumn};
use Filament\Tables\Filters\{SelectFilter, TernaryFilter};
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;
use Filament\Actions\{EditAction, DeleteAction};
class ProductResource extends Resource {
 protected static string | \UnitEnum | null $navigationGroup = "Catalog";
 protected static ?string $model = Product::class;
 public static function form(Schema $schema): Schema {
  return $schema->components([
   Section::make('Product identity')->schema([
    Select::make('category_id')->relationship('category','name')->searchable()->preload()->required(),
    TextInput::make('name')->required()->maxLength(255)->live(onBlur: true)->afterStateUpdated(fn (Set $set, ?string $state, string $operation) => $operation === 'create' ? $set('slug', Str::slug($state ?? '')) : null),
    TextInput::make('slug')->required()->maxLength(255)->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')->unique(ignoreRecord: true),
    Select::make('availability')->options(['concept'=>'Concept','preview'=>'Preview','available'=>'Available','coming_soon'=>'Coming soon'])->default('concept')->required(),
   ])->columns(2),
   Section::make('English content')->schema([TextInput::make('title_en')->required()->maxLength(255),Textarea::make('description_en'),Textarea::make('body_en')->rows(8)]),
   Section::make('Indonesian content')->schema([TextInput::make('title_id')->required()->maxLength(255),Textarea::make('description_id'),Textarea::make('body_id')->rows(8)]),
   Section::make('Visual assets')->schema(array_map(fn ($field) => FileUpload::make($field)->image()->acceptedFileTypes(['image/jpeg','image/png','image/webp'])->disk('public')->directory('products/'.$field)->maxSize(2048), ['thumbnail','banner','icon','og_image'])),
   Section::make('Product features and benefits')->schema([
    Repeater::make('features')->schema([TextInput::make('title_en')->required()->maxLength(255),TextInput::make('title_id')->required()->maxLength(255),Textarea::make('description_en'),Textarea::make('description_id')])->maxItems(30)->defaultItems(0),
    Repeater::make('benefits')->schema([TextInput::make('title_en')->required()->maxLength(255),TextInput::make('title_id')->required()->maxLength(255),Textarea::make('description_en'),Textarea::make('description_id')])->maxItems(30)->defaultItems(0),
    Repeater::make('faqs')->schema([TextInput::make('question_en')->required()->maxLength(255),TextInput::make('question_id')->required()->maxLength(255),Textarea::make('answer_en')->required(),Textarea::make('answer_id')->required()])->maxItems(30)->defaultItems(0),
   ]),
   Section::make('Screenshot gallery')->schema([
    Repeater::make('screenshots')->relationship()->orderColumn('sort_order')->schema([
     Select::make('media_asset_id')->relationship('mediaAsset','name')->searchable()->required(),
     TextInput::make('caption_en')->maxLength(255),TextInput::make('caption_id')->maxLength(255),
    ])->maxItems(20)->defaultItems(0),
    TextInput::make('video_url')->url()->regex('/^https?:\/\//i')->maxLength(255),
   ]),
   Section::make('Demo & inquiry')->schema([
    Toggle::make('demo_enabled')->live(), TextInput::make('demo_url')->url()->regex('/^https?:\/\//i')->maxLength(255)->required(fn ($get) => (bool) $get('demo_enabled')),
    Toggle::make('inquiry_enabled'), TextInput::make('cta_en')->maxLength(80)->default("I'm interested"), TextInput::make('cta_id')->maxLength(80)->default('Saya tertarik'),
   ])->columns(2),
   Section::make('Publishing')->schema([Select::make('status')->options(['draft'=>'Draft','published'=>'Published','archived'=>'Archived'])->default('draft')->required(),Toggle::make('featured'),TextInput::make('sort_order')->integer()->minValue(0)->maxValue(2147483647)->default(0)->required()]),
   Section::make('SEO')->schema([TextInput::make('seo_title_en')->maxLength(255),TextInput::make('seo_title_id')->maxLength(255),Textarea::make('seo_description_en'),Textarea::make('seo_description_id')])->columns(2),
  ]);
 }
 public static function table(Table $table): Table {
  return $table->columns([
   TextColumn::make('name')->searchable()->sortable(), TextColumn::make('category.name')->sortable(),TextColumn::make('slug')->searchable(),
   TextColumn::make('status')->badge()->color(fn (string $state) => match($state){'published'=>'success','archived'=>'gray',default=>'warning'}),
   TextColumn::make('availability')->badge(), IconColumn::make('featured')->boolean(),IconColumn::make('demo_enabled')->boolean(),TextColumn::make('sort_order')->sortable(),TextColumn::make('updated_at')->dateTime()->sortable(),
  ])->filters([SelectFilter::make('category')->relationship('category','name'),SelectFilter::make('status')->options(['draft'=>'Draft','published'=>'Published','archived'=>'Archived']),SelectFilter::make('availability')->options(['concept'=>'Concept','preview'=>'Preview','available'=>'Available','coming_soon'=>'Coming soon']),TernaryFilter::make('featured')])->defaultSort('sort_order')->recordActions([EditAction::make(), DeleteAction::make()->visible(fn (Product $record) => !$record->leads()->exists())]);
 }
 public static function getPages(): array { return ['index' => Pages\ManageProducts::route('/')]; }
 
}
