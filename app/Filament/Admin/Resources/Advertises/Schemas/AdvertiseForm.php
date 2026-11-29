<?php

namespace App\Filament\Admin\Resources\Advertises\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class AdvertiseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('banner')
                    ->image()
                    ->required(),
                TextInput::make('redirect_url')
                    ->url()
                    ->required(),
                TextInput::make('company_name')
                    ->required(),
                TextInput::make('contact_no')
                    ->required(),
                Textarea::make('content')
                    ->required()
                    ->columnSpanFull(),
                Toggle::make('status')
                    ->required(),
            ]);
    }
}
