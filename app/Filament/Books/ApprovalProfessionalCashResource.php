<?php

namespace App\Filament\Books;

use App\Filament\Books\ApprovalProfessionalCashResource\Pages;
use App\Models\ApprovalProfessionalCash;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ApprovalProfessionalCashResource extends Resource
{
    protected static ?string $model = ApprovalProfessionalCash::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationLabel = 'Money · Beacongate';

    protected static ?string $modelLabel = 'Money · Beacongate';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('money_title')->label('Money record')->required()->maxLength(180),
                Forms\Components\Select::make('method_name')->label('Method')->options(['cash' => 'Cash', 'card' => 'Card', 'transfer' => 'Transfer', 'credit' => 'Credit'])->required(),
                Forms\Components\TextInput::make('reference_code')->label('Reference')->required()->maxLength(180),
                Forms\Components\DatePicker::make('chase_on')->label('Chase on'),
                Forms\Components\Toggle::make('receipt_sent')->label('Receipt sent'),
                Forms\Components\TextInput::make('late_fee')->label('Late fee')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('money_title')->label('Money record')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('method_name')->label('Method')->badge()->searchable(),
                Tables\Columns\TextColumn::make('reference_code')->label('Reference')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('chase_on')->label('Chase on')->date()->sortable(),
                Tables\Columns\IconColumn::make('receipt_sent')->label('Receipt sent')->boolean(),
                Tables\Columns\TextColumn::make('late_fee')->label('Late fee')->searchable()->sortable(),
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
