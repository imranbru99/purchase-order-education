<?php

namespace App\Filament\Books;

use App\Filament\Books\PurchaseOrderEducationRecordResource\Pages;
use App\Models\PurchaseOrderEducationRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PurchaseOrderEducationRecordResource extends Resource
{
    protected static ?string $model = PurchaseOrderEducationRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Purchase Order Education';

    protected static ?string $modelLabel = 'Purchase Order Education';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('po_number')->label('Purchase order number')->required()->maxLength(180),
                Forms\Components\TextInput::make('vendor_name')->label('Vendor')->required()->maxLength(180),
                Forms\Components\TextInput::make('line_count')->label('Lines')->numeric(),
                Forms\Components\TextInput::make('received_qty')->label('Received quantity')->numeric(),
                Forms\Components\DatePicker::make('opened_on')->label('Opened'),
                Forms\Components\TextInput::make('channel_name')->label('Channel')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('po_number')->label('Purchase order number')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('vendor_name')->label('Vendor')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('line_count')->label('Lines')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('received_qty')->label('Received quantity')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('opened_on')->label('Opened')->date()->sortable(),
                Tables\Columns\TextColumn::make('channel_name')->label('Channel')->searchable()->sortable(),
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
