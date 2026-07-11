<?php

namespace App\Filament\Resources\StockMovements\Tables;

use App\Enums\StockMovementType;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class StockMovementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('item.name')
                    ->label('Item')
                    ->searchable(),
                TextColumn::make('type')
                    ->badge()
                    ->color(fn (StockMovementType $state) => $state->color())
                    ->formatStateUsing(fn (StockMovementType $state) => $state->label()),
                TextColumn::make('quantity')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('department.name')
                    ->label('Department')
                    ->placeholder('-'),
                TextColumn::make('performedBy.name')
                    ->label('Performed by'),
                TextColumn::make('note')
                    ->placeholder('-')
                    ->limit(50),
                TextColumn::make('moved_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->options(fn () => collect(StockMovementType::cases())->mapWithKeys(fn ($case) => [$case->value => $case->label()])),
            ])
            ->defaultSort('moved_at', 'desc')
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
