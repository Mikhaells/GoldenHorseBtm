<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        Textarea::make('description')
                            ->required()
                            ->rows(4)
                            ->columnSpanFull(),
                        TextInput::make('price')
                            ->numeric()
                            ->required()
                            ->prefix('Rp'),
                        TextInput::make('price_note')
                            ->placeholder('mis. /malam, /jam, mulai dari, dll.')
                            ->maxLength(255),
                        TextInput::make('icon')
                            ->placeholder('Nama ikon Blade (mis. heroicon-s-squares-2x2)')
                            ->maxLength(255),
                        FileUpload::make('image_path')
                            ->image()
                            ->directory('services')
                            ->imageEditor(),
                        Toggle::make('is_active')
                            ->default(true),
                    ])
                    ->columns(2),
            ]);
    }
}
