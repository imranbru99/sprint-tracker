<?php

namespace App\Filament\Desk;

use App\Filament\Desk\SprintResource\Pages;
use App\Models\Sprint;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SprintResource extends Resource
{
    protected static ?string $model = Sprint::class;

    protected static ?string $navigationIcon = 'heroicon-o-flag';

    protected static ?string $navigationLabel = 'Sprints';

    protected static ?string $modelLabel = 'Sprint Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('name')->label('Sprint')->required()->maxLength(180),
                Forms\Components\TextInput::make('goal')->label('Goal')->required()->maxLength(180),
                Forms\Components\DatePicker::make('start_on')->label('Start'),
                Forms\Components\DatePicker::make('end_on')->label('End'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Sprint')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('goal')->label('Goal')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('start_on')->label('Start')->date()->sortable(),
                Tables\Columns\TextColumn::make('end_on')->label('End')->date()->sortable(),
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
