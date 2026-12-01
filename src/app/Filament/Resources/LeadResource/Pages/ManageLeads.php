<?php
namespace App\Filament\Resources\LeadResource\Pages;
use App\Filament\Resources\LeadResource;
use Filament\Resources\Pages\ManageRecords;
use Filament\Actions\CreateAction;
class ManageLeads extends ManageRecords { protected static string $resource = LeadResource::class; protected function getHeaderActions(): array { return [\Filament\Actions\Action::make('utmBuilder')->label('UTM Builder')->schema([
 \Filament\Forms\Components\Select::make('product')->options(fn()=>\App\Models\Product::published()->pluck('name','slug'))->required()->live(),
 \Filament\Forms\Components\Select::make('locale')->options(['en'=>'English','id'=>'Indonesia'])->default('en')->required()->live(),
 ...array_map(fn($field)=>\Filament\Forms\Components\TextInput::make($field)->maxLength(100)->regex('/^[a-zA-Z0-9][a-zA-Z0-9 _.-]{0,99}$/D')->required(in_array($field,['utm_source','utm_medium','utm_campaign']))->live(onBlur:true),\App\Services\LeadAttribution::FIELDS),
 \Filament\Forms\Components\Placeholder::make('campaign_url')->content(function(\Filament\Schemas\Components\Utilities\Get $get){if(!$get('product'))return 'Select a product';$query=[];foreach(\App\Services\LeadAttribution::FIELDS as $field){if($get($field))$query[$field]=$get($field);}return route('site.product',['locale'=>$get('locale')?:'en','slug'=>$get('product')]+$query);})
 ])->modalSubmitAction(false)->modalCancelActionLabel('Close')]; } }
