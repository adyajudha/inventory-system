<?php

namespace App\Filament\Resources\ContentBlocks\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ContentBlockForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('key')
                    ->helperText('Used in code to look up this block, e.g. "dashboard-banner". Cannot be changed after creation.')
                    ->required()
                    ->maxLength(100)
                    ->unique(ignoreRecord: true)
                    ->disabledOn('edit'),
                TextInput::make('title')
                    ->maxLength(150),
                RichEditor::make('body')
                    ->columnSpanFull(),
                Toggle::make('is_visible')
                    ->default(true)
                    ->required(),
            ]);
    }
}
