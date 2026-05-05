<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use App\Models\Testimonial;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Testimonial')
                    ->schema([
                        TextInput::make('name')->required()->maxLength(255),
                        TextInput::make('role')->maxLength(255),
                        TextInput::make('organization')->maxLength(255),
                        Textarea::make('quote')->required()->columnSpanFull(),
                        Select::make('rating')
                            ->options([
                                1 => '1',
                                2 => '2',
                                3 => '3',
                                4 => '4',
                                5 => '5',
                            ]),
                        FileUpload::make('image')->disk('public')->image()->directory('testimonials'),
                        Select::make('customer_id')->relationship('customer', 'name')->searchable()->preload(),
                        Select::make('service_id')->relationship('service', 'title')->preload(),
                        Select::make('case_study_id')->relationship('caseStudy', 'title')->preload(),
                        Select::make('product_id')->relationship('product', 'title')->searchable()->preload(),
                        Select::make('project_id')->relationship('project', 'title')->searchable()->preload(),
                        Select::make('source_type')->default('admin')->options(Testimonial::SOURCE_TYPES),
                        Select::make('status')->default('visible')->options(Testimonial::STATUSES),
                        Textarea::make('moderation_notes')->columnSpanFull(),
                        Toggle::make('is_featured'),
                        Toggle::make('is_published'),
                    ])
                    ->columns(2),
            ]);
    }
}
