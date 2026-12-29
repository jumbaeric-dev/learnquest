<?php

namespace App\Filament\Resources\Parents\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ParentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Parent account')
                ->schema([
                    TextInput::make('name')
                        ->required()
                        ->maxLength(255),

                    TextInput::make('email')
                        ->email()
                        ->required()
                        ->maxLength(255)
                        ->unique(ignoreRecord: true),
                ])
                ->columns(2),
        ]);
    }
}
