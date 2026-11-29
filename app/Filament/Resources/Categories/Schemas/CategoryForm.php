<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),

                TextInput::make('slug')
                    ->required(),

                FileUpload::make('image')
                    ->image()
                    ->directory('categories')
                    ->required(),

                Section::make('SEO')
                    ->columnSpan(2)
                    ->collapsed()
                    ->schema([
                        TextInput::make('meta_title')
                            ->default(null),

                        TextInput::make('meta_key')
                            ->default(null),

                        Textarea::make('meta_description')
                            ->default(null)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
