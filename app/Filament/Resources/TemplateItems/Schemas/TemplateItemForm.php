<?php

namespace App\Filament\Resources\TemplateItems\Schemas;

use App\Models\TemplateItem;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TemplateItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Template')
                ->schema([
                    Select::make('template_category_id')->relationship('category', 'name')->searchable()->preload(),
                    TextInput::make('title')->required()->maxLength(255),
                    TextInput::make('slug')->required()->unique(ignoreRecord: true)->maxLength(255),
                    Textarea::make('short_description')->columnSpanFull(),
                    RichEditor::make('description')->columnSpanFull(),
                ])
                ->columns(2),
            Section::make('Access and files')
                ->schema([
                    Select::make('access_type')->required()->default('public')->options(TemplateItem::ACCESS_TYPES),
                    Select::make('related_product_id')->relationship('relatedProduct', 'title')->searchable()->preload(),
                    FileUpload::make('preview_image')->disk('public')->image()->directory('templates/previews'),
                    FileUpload::make('file_path')->disk('local')->directory('templates/files'),
                    TextInput::make('file_name')->maxLength(255),
                    Toggle::make('is_featured'),
                    Toggle::make('is_published'),
                ])
                ->columns(2),
        ]);
    }
}
