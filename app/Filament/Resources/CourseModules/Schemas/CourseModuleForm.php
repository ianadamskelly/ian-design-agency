<?php

namespace App\Filament\Resources\CourseModules\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CourseModuleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Course module')
                ->schema([
                    Select::make('course_id')->relationship('course', 'title')->required()->searchable()->preload(),
                    TextInput::make('title')->required()->maxLength(255),
                    Textarea::make('description')->columnSpanFull(),
                    TextInput::make('sort_order')->numeric()->default(0),
                    Toggle::make('is_published')->default(true),
                ])
                ->columns(2),
        ]);
    }
}
