<?php

namespace App\Filament\Books;

use App\Filament\Books\WholesaleCatalogRecordResource\Pages;
use App\Models\WholesaleCatalogRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class WholesaleCatalogRecordResource extends Resource
{
    protected static ?string $model = WholesaleCatalogRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Wholesale Catalog';

    protected static ?string $modelLabel = 'Wholesale Catalog';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('order_no')->label('Order number')->required()->maxLength(180),
                Forms\Components\TextInput::make('account_name')->label('Account')->required()->maxLength(180),
                Forms\Components\TextInput::make('location_name')->label('Location')->required()->maxLength(180),
                Forms\Components\TextInput::make('handler_name')->label('Handler')->required()->maxLength(180),
                Forms\Components\TextInput::make('tax_amount')->label('Tax')->numeric(),
                Forms\Components\TextInput::make('sequence_no')->label('Sequence')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('order_no')->label('Order number')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('account_name')->label('Account')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('location_name')->label('Location')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('handler_name')->label('Handler')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('tax_amount')->label('Tax')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('sequence_no')->label('Sequence')->searchable()->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
