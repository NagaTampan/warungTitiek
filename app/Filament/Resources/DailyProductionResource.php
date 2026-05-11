<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DailyProductionResource\Pages;
use App\Filament\Resources\DailyProductionResource\RelationManagers;
use App\Models\DailyProduction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DailyProductionResource extends Resource
{
    protected static ?string $model = DailyProduction::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('menu_id')
                    ->required()
                    ->numeric(),
                Forms\Components\DatePicker::make('production_date')
                    ->required(),
                Forms\Components\TextInput::make('predicted_portions')
                    ->required()
                    ->numeric(),
                Forms\Components\TextInput::make('actual_portions')
                    ->numeric(),
                Forms\Components\Toggle::make('is_cooked')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('menu_id')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('production_date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('predicted_portions')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('actual_portions')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_cooked')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListDailyProductions::route('/'),
            'create' => Pages\CreateDailyProduction::route('/create'),
            'edit' => Pages\EditDailyProduction::route('/{record}/edit'),
        ];
    }
}
