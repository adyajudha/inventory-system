<?php

namespace App\Filament\Resources\ItemRequests\Schemas;

use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ItemRequestInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('user.name')
                    ->label('Requested by'),
                TextEntry::make('department.name')
                    ->label('Department'),
                TextEntry::make('status')
                    ->badge(),
                TextEntry::make('requested_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('decidedBy.name')
                    ->label('Decided by')
                    ->placeholder('-'),
                TextEntry::make('decided_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('notes')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('decision_notes')
                    ->placeholder('-')
                    ->columnSpanFull(),
                RepeatableEntry::make('lines')
                    ->label('Requested items')
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('item.name')
                            ->label('Item'),
                        TextEntry::make('quantity')
                            ->numeric(),
                    ])
                    ->columns(2),
            ]);
    }
}
