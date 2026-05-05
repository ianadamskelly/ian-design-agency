<?php

namespace App\Filament\Resources\MediaItems\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MediaItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Media')
                    ->schema([
                        Select::make('uploaded_by')->relationship('uploader', 'name')->preload(),
                        TextInput::make('disk')->required()->default('public')->maxLength(255),
                        FileUpload::make('file_path')->disk('public')->required()->directory('media'),
                        TextInput::make('file_name')->required()->maxLength(255),
                        TextInput::make('mime_type')->maxLength(255),
                        TextInput::make('file_size')->numeric(),
                        TextInput::make('category')->maxLength(255),
                        TextInput::make('alt_text')->maxLength(255),
                        Textarea::make('caption')->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}
