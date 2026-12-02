<?php

namespace App\Filament\Desk;

use App\Filament\Desk\DebtRowResource\Pages;
use App\Models\DebtRow;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DebtRowResource extends Resource
{
    protected static ?string $model = DebtRow::class;

    protected static ?string $navigationIcon = 'heroicon-o-scale';

    protected static ?string $navigationLabel = 'Debts';

    protected static ?string $modelLabel = 'Debt Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('lender')->label('Lender')->required()->maxLength(180),
                Forms\Components\TextInput::make('balance')->label('Balance')->numeric(),
                Forms\Components\TextInput::make('rate')->label('Rate')->numeric(),
                Forms\Components\DatePicker::make('next_pay')->label('Next payment'),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('lender')->label('Lender')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('balance')->label('Balance')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('rate')->label('Rate')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('next_pay')->label('Next payment')->date()->sortable(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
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
