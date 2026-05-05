<?php

namespace App\Filament\Resources\CourseEnrollments\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CourseEnrollmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Course enrollment')
                ->schema([
                    Select::make('course_id')->relationship('course', 'title')->required()->searchable()->preload(),
                    Select::make('customer_id')->relationship('customer', 'name')->required()->searchable()->preload(),
                    Select::make('status')->required()->default('active')->options([
                        'active' => 'Active',
                        'completed' => 'Completed',
                        'paused' => 'Paused',
                    ]),
                    DateTimePicker::make('started_at'),
                    DateTimePicker::make('completed_at'),
                ])
                ->columns(2),
        ]);
    }
}
