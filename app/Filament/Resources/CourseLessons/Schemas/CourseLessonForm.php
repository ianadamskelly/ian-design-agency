<?php

namespace App\Filament\Resources\CourseLessons\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CourseLessonForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Lesson')
                ->schema([
                    Select::make('course_module_id')->relationship('module', 'title')->required()->searchable()->preload(),
                    TextInput::make('title')->required()->maxLength(255),
                    Textarea::make('summary')->columnSpanFull(),
                    RichEditor::make('content')->columnSpanFull(),
                    TextInput::make('video_url')->url()->maxLength(255),
                    FileUpload::make('file_path')->disk('local')->directory('courses/lessons'),
                    TextInput::make('file_name')->maxLength(255),
                    TextInput::make('sort_order')->numeric()->default(0),
                    Toggle::make('is_preview'),
                    Toggle::make('is_published')->default(true),
                ])
                ->columns(2),
        ]);
    }
}
