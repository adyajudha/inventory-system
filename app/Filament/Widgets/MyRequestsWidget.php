<?php

namespace App\Filament\Widgets;

use App\Enums\ItemRequestStatus;
use App\Models\ItemRequest;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class MyRequestsWidget extends TableWidget
{
    protected static ?string $heading = 'My Recent Requests';

    public static function canView(): bool
    {
        return auth()->user()->hasRole('employee');
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => ItemRequest::query()
                ->where('user_id', auth()->id())
                ->latest('requested_at')
                ->limit(5))
            ->paginated(false)
            ->columns([
                TextColumn::make('id')->label('#'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (ItemRequestStatus $state) => $state->color())
                    ->formatStateUsing(fn (ItemRequestStatus $state) => $state->label()),
                TextColumn::make('requested_at')
                    ->dateTime(),
            ]);
    }
}
