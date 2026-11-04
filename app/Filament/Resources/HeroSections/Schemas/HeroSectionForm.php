<?php

namespace App\Filament\Resources\HeroSections\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class HeroSectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Konten')
                    ->schema([
                        TextInput::make('badge')
                            ->maxLength(255),
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255),
                        Textarea::make('description')
                            ->required()
                            ->rows(3)
                            ->columnSpanFull(),
                        FileUpload::make('image_url')
                            ->image()
                            ->imageEditor()
                            ->directory('hero')
                            ->columnSpanFull(),
                    ]),
                Section::make('Tombol')
                    ->schema([
                        TextInput::make('primary_button_text')
                            ->maxLength(255),
                        TextInput::make('primary_button_url')
                            ->maxLength(255),
                        TextInput::make('secondary_button_text')
                            ->maxLength(255),
                        TextInput::make('secondary_button_url')
                            ->maxLength(255),
                    ])
                    ->columns(2),
                Section::make('Status')
                    ->schema([
                        Toggle::make('is_active')
                            ->default(true),
                    ]),
            ]);
    }
}
