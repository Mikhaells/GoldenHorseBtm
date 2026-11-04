<?php

namespace App\Filament\Resources\Galleries\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GalleryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255),
                        FileUpload::make('image_path')
                            ->image()
                            ->imageEditor()
                            ->directory('galleries')
                            ->required()
                            ->columnSpanFull(),
                        Select::make('category')
                            ->options([
                                'general' => 'Umum',
                                'interior' => 'Interior',
                                'event' => 'Acara',
                                'menu' => 'Menu',
                            ])
                            ->default('general'),
                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0),
                    ])
                    ->columns(2),
            ]);
    }
}
