<?php

namespace App\Filament\Resources\CarStores;

use App\Filament\Resources\CarStores\Pages\CreateCarStore;
use App\Filament\Resources\CarStores\Pages\EditCarStore;
use App\Filament\Resources\CarStores\Pages\ListCarStores;
use App\Models\CarStore;
use BackedEnum;
use UnitEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;

class CarStoreResource extends Resource
{
    protected static ?string $model = CarStore::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingStorefront;

    protected static string|UnitEnum|null $navigationGroup = 'Store Management';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('city_id')
                    ->label('City Location')
                    ->relationship('city', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('name')
                    ->label('Store Name')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),

                TextInput::make('slug')
                    ->label('Slug')
                    ->required()
                    ->maxLength(255)
                    ->readOnly(),

                TextInput::make('phone_number')
                    ->label('Store Phone')
                    ->tel()
                    ->required()
                    ->maxLength(20),

                TextInput::make('cs_name')
                    ->label('Customer Service Contact Person')
                    ->required()
                    ->maxLength(255),

                Select::make('carServices')
                    ->label('Offered Car Services')
                    ->relationship('carServices', 'name')
                    ->multiple()
                    ->preload()
                    ->required(),

                Toggle::make('is_open')
                    ->label('Store is Open')
                    ->default(true)
                    ->required(),

                Toggle::make('is_full')
                    ->label('Store Queue is Full')
                    ->default(false)
                    ->required(),

                FileUpload::make('thumbnail')
                    ->label('Main Store Thumbnail')
                    ->image()
                    ->directory('car_stores')
                    ->required()
                    ->columnSpanFull(),

                Textarea::make('address')
                    ->label('Full Address')
                    ->required()
                    ->rows(3)
                    ->columnSpanFull(),

                Repeater::make('photos')
                    ->label('Store Gallery Photos')
                    ->relationship('photos')
                    ->schema([
                        FileUpload::make('photo')
                            ->label('Photo')
                            ->image()
                            ->directory('car_stores/gallery')
                            ->required(),
                    ])
                    ->grid(2)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                ImageColumn::make('thumbnail')
                    ->label('Thumbnail')
                    ->circular(),

                TextColumn::make('name')
                    ->label('Store Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('city.name')
                    ->label('City')
                    ->searchable()
                    ->sortable(),

                IconColumn::make('is_open')
                    ->label('Open')
                    ->boolean(),

                IconColumn::make('is_full')
                    ->label('Full')
                    ->boolean(),

                TextColumn::make('phone_number')
                    ->label('Phone')
                    ->searchable(),

                TextColumn::make('cs_name')
                    ->label('CS Person')
                    ->searchable(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('city_id')
                    ->label('City')
                    ->relationship('city', 'name'),
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCarStores::route('/'),
            'create' => CreateCarStore::route('/create'),
            'edit' => EditCarStore::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
