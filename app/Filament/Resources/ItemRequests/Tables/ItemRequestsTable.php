<?php

namespace App\Filament\Resources\ItemRequests\Tables;

use App\Actions\ApproveItemRequestAction;
use App\Enums\ItemRequestStatus;
use App\Exceptions\InsufficientStockException;
use App\Models\ItemRequest;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ItemRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('#')
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('Requested by')
                    ->searchable(),
                TextColumn::make('department.name')
                    ->label('Department')
                    ->searchable(),
                TextColumn::make('lines_count')
                    ->label('Items')
                    ->counts('lines')
                    ->numeric(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (ItemRequestStatus $state) => $state->color())
                    ->formatStateUsing(fn (ItemRequestStatus $state) => $state->label()),
                TextColumn::make('requested_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('decidedBy.name')
                    ->label('Decided by')
                    ->placeholder('-'),
                TextColumn::make('decided_at')
                    ->dateTime()
                    ->placeholder('-')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->defaultSort('id', 'desc')
            ->recordActions([
                ViewAction::make(),
                Action::make('approve')
                    ->color('success')
                    ->icon('heroicon-o-check-circle')
                    ->visible(fn (ItemRequest $record) => $record->status === ItemRequestStatus::Pending && auth()->user()->can('Approve:ItemRequest'))
                    ->requiresConfirmation()
                    ->action(function (ItemRequest $record) {
                        try {
                            app(ApproveItemRequestAction::class)->handle($record, auth()->user());

                            Notification::make()
                                ->success()
                                ->title('Request approved')
                                ->send();
                        } catch (InsufficientStockException $exception) {
                            Notification::make()
                                ->danger()
                                ->title('Insufficient stock')
                                ->body($exception->getMessage())
                                ->send();
                        }
                    }),
                Action::make('reject')
                    ->color('danger')
                    ->icon('heroicon-o-x-circle')
                    ->visible(fn (ItemRequest $record) => $record->status === ItemRequestStatus::Pending && auth()->user()->can('Approve:ItemRequest'))
                    ->requiresConfirmation()
                    ->schema([
                        Textarea::make('decision_notes')
                            ->label('Reason')
                            ->required(),
                    ])
                    ->action(function (ItemRequest $record, array $data) {
                        $record->update([
                            'status' => ItemRequestStatus::Rejected,
                            'decided_by' => auth()->id(),
                            'decided_at' => now(),
                            'decision_notes' => $data['decision_notes'],
                        ]);

                        Notification::make()
                            ->warning()
                            ->title('Request rejected')
                            ->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
