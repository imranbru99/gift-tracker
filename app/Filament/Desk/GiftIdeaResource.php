<?php

namespace App\Filament\Desk;

use App\Filament\Desk\GiftIdeaResource\Pages;
use App\Models\GiftIdea;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GiftIdeaResource extends Resource
{
    protected static ?string $model = GiftIdea::class;

    protected static ?string $navigationIcon = 'heroicon-o-gift';

    protected static ?string $navigationLabel = 'Gifts';

    protected static ?string $modelLabel = 'Gift Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('person')->label('Person')->required()->maxLength(180),
                Forms\Components\TextInput::make('occasion')->label('Occasion')->required()->maxLength(180),
                Forms\Components\TextInput::make('idea')->label('Idea')->required()->maxLength(180),
                Forms\Components\Toggle::make('bought')->label('Bought'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('person')->label('Person')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('occasion')->label('Occasion')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('idea')->label('Idea')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('bought')->label('Bought')->boolean(),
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
