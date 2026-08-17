<?php

namespace App\Filament\Resources\BookingTransactions;

use App\Filament\Resources\BookingTransactions\Pages\CreateBookingTransaction;
use App\Filament\Resources\BookingTransactions\Pages\EditBookingTransaction;
use App\Filament\Resources\BookingTransactions\Pages\ListBookingTransactions;
use App\Models\BookingTransaction;
use App\Models\CarService;
use BackedEnum;
use UnitEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class BookingTransactionResource extends Resource
{
    protected static ?string $model = BookingTransaction::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCreditCard;

    protected static string|UnitEnum|null $navigationGroup = 'Transactions';

    protected static ?string $recordTitleAttribute = 'trx_id';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('trx_id')
                    ->label('Transaction ID')
                    ->default(fn () => BookingTransaction::generateUniqueTrxId())
                    ->required()
                    ->readOnly()
                    ->maxLength(255),

                TextInput::make('name')
                    ->label('Customer Name')
                    ->required()
                    ->maxLength(255),

                TextInput::make('phone_number')
                    ->label('Customer Phone')
                    ->tel()
                    ->required()
                    ->maxLength(20),

                Select::make('car_store_id')
                    ->label('Car Wash Store')
                    ->relationship('carStore', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('car_service_id')
                    ->label('Car Service')
                    ->relationship('carService', 'name')
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set) {
                        if ($service = CarService::find($state)) {
                            $set('total_amount', $service->price);
                        }
                    })
                    ->required(),

                TextInput::make('total_amount')
                    ->label('Total Amount')
                    ->required()
                    ->numeric()
                    ->prefix('Rp')
                    ->minValue(0),

                DatePicker::make('started_at')
                    ->label('Booking Date')
                    ->required()
                    ->default(now()),

                TimePicker::make('time_at')
                    ->label('Booking Time')
                    ->required()
                    ->default(now()),

                Toggle::make('is_paid')
                    ->label('Payment Status (Paid)')
                    ->default(false)
                    ->required(),

                FileUpload::make('proof')
                    ->label('Payment Proof Photo')
                    ->image()
                    ->directory('payment_proofs')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('trx_id')
            ->columns([
                TextColumn::make('trx_id')
                    ->label('Trx Code')
                    ->searchable()
                    ->copyable()
                    ->weight('bold')
                    ->sortable(),

                TextColumn::make('name')
                    ->label('Customer')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('phone_number')
                    ->label('Phone')
                    ->searchable(),

                TextColumn::make('carStore.name')
                    ->label('Store')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('carService.name')
                    ->label('Service')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('total_amount')
                    ->label('Amount')
                    ->money('IDR', locale: 'id')
                    ->sortable(),

                IconColumn::make('is_paid')
                    ->label('Paid')
                    ->boolean()
                    ->sortable(),

                ImageColumn::make('proof')
                    ->label('Proof')
                    ->circular(),

                TextColumn::make('started_at')
                    ->label('Date')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('time_at')
                    ->label('Time')
                    ->time('H:i')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('is_paid')
                    ->label('Payment Status')
                    ->boolean()
                    ->trueLabel('Paid Only')
                    ->falseLabel('Unpaid Only'),

                SelectFilter::make('car_store_id')
                    ->label('Store')
                    ->relationship('carStore', 'name'),

                SelectFilter::make('car_service_id')
                    ->label('Service')
                    ->relationship('carService', 'name'),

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
            'index' => ListBookingTransactions::route('/'),
            'create' => CreateBookingTransaction::route('/create'),
            'edit' => EditBookingTransaction::route('/{record}/edit'),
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
