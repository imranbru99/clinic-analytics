<?php

namespace App\Filament\Books;

use App\Filament\Books\ClinicAnalyticsRecordResource\Pages;
use App\Models\ClinicAnalyticsRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ClinicAnalyticsRecordResource extends Resource
{
    protected static ?string $model = ClinicAnalyticsRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Clinic Analytics';

    protected static ?string $modelLabel = 'Clinic Analytics';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('chart_no')->label('Chart')->required()->maxLength(180),
                Forms\Components\TextInput::make('clinician_name')->label('Clinician')->required()->maxLength(180),
                Forms\Components\TextInput::make('fee_amount')->label('Fee')->numeric(),
                Forms\Components\TextInput::make('reference_code')->label('Reference')->required()->maxLength(180),
                Forms\Components\TextInput::make('quantity_count')->label('Quantity')->numeric(),
                Forms\Components\TextInput::make('handler_name')->label('Handler')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('chart_no')->label('Chart')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('clinician_name')->label('Clinician')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('fee_amount')->label('Fee')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('reference_code')->label('Reference')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('quantity_count')->label('Quantity')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('handler_name')->label('Handler')->searchable()->sortable(),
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
